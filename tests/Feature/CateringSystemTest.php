<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\User;
use App\Services\BillingCalculator;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CateringSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->admin = User::query()->where('email', 'admin@catering.com')->firstOrFail();

        $staffRole = Role::query()->where('slug', 'staff')->firstOrFail();
        $this->staff = User::query()->create([
            'role_id' => $staffRole->id,
            'name' => 'Staff Member',
            'email' => 'staff@catering.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
    }

    public function test_guest_is_redirected_and_admin_can_login_and_logout(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $this->post(route('login.attempt'), [
            'email' => 'admin@catering.com',
            'password' => 'wrong',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.attempt'), [
            'email' => 'admin@catering.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($this->admin);
        $this->get(route('dashboard'))->assertOk()->assertSee('Total Revenue');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_deactivated_user_cannot_login(): void
    {
        $this->staff->update(['is_active' => false]);

        $this->post(route('login.attempt'), [
            'email' => 'staff@catering.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_billing_calculator_handles_qty_weight_and_addition_accurately(): void
    {
        $qtyLine = BillingCalculator::calculateLineAmount(1000, 50, null, 500);
        $this->assertSame(50500.0, $qtyLine);

        $weightLine = BillingCalculator::calculateLineAmount(1500, null, '12.5 kg', 250);
        $this->assertSame(19000.0, $weightLine);

        $qtyPrecedenceLine = BillingCalculator::calculateLineAmount(500, 3, '10 kg', 100);
        $this->assertSame(1600.0, $qtyPrecedenceLine);

        $textWeightLine = BillingCalculator::calculateLineAmount(800, null, 'ABHI', 200);
        $this->assertSame(200.0, $textWeightLine);

        $totals = BillingCalculator::calculateDocumentTotals(10000, 12000);
        $this->assertSame(10000.0, $totals['discount']);
        $this->assertSame(0.0, $totals['subtotal']);
    }

    public function test_staff_role_permissions_are_strictly_enforced(): void
    {
        $customer = Customer::query()->create([
            'name' => 'Ali Caterers',
            'phone' => '0300-1112223',
            'customer_type' => 'regular',
            'address' => 'Latifabad Unit 7, Hyderabad',
        ]);

        $invoice = Invoice::query()->create([
            'invoice_number' => 'INV-9001',
            'invoice_date' => now()->toDateString(),
            'customer_id' => $customer->id,
            'total_amount' => 10000,
            'discount_amount' => 0,
            'subtotal_amount' => 10000,
            'paid_amount' => 0,
            'balance_due' => 10000,
            'payment_status' => 'unpaid',
            'created_by' => $this->admin->id,
        ]);

        $payment = $invoice->payments()->create([
            'receipt_number' => 'RCP-9001',
            'customer_id' => $customer->id,
            'payment_date' => now()->toDateString(),
            'amount' => 2000,
            'payment_method' => 'cash',
            'payment_type' => 'advance',
            'received_by' => $this->admin->id,
        ]);

        $quotation = Quotation::query()->create([
            'quotation_number' => 'QTN-9001',
            'quotation_date' => now()->toDateString(),
            'customer_id' => $customer->id,
            'total_amount' => 5000,
            'discount_amount' => 0,
            'subtotal_amount' => 5000,
            'status' => 'draft',
        ]);

        $menuItem = MenuItem::query()->firstOrFail();

        $this->actingAs($this->staff);

        // Allowed routes
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('events.index'))->assertOk();
        $this->get(route('menu.index'))->assertOk();
        $this->get(route('invoices.index'))->assertOk();
        $this->get(route('invoices.create'))->assertOk();
        $this->get(route('invoices.show', $invoice))->assertOk();
        $this->get(route('quotations.index'))->assertOk();
        $this->get(route('payments.index'))->assertOk();
        $this->get(route('payments.create'))->assertOk();
        $this->get(route('reports.index'))->assertOk();

        // Forbidden admin-only routes
        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('settings.index'))->assertForbidden();
        $this->put(route('settings.update'), ['business_name' => 'Hacked'])->assertForbidden();
        $this->get(route('menu.create'))->assertForbidden();
        $this->get(route('menu.edit', $menuItem))->assertForbidden();
        $this->delete(route('menu.destroy', $menuItem))->assertForbidden();
        $this->get(route('invoices.edit', $invoice))->assertForbidden();
        $this->put(route('invoices.update', $invoice), [])->assertForbidden();
        $this->delete(route('invoices.destroy', $invoice))->assertForbidden();
        $this->get(route('quotations.edit', $quotation))->assertForbidden();
        $this->delete(route('quotations.destroy', $quotation))->assertForbidden();
        $this->delete(route('payments.destroy', $payment))->assertForbidden();
    }

    public function test_full_customer_event_quotation_invoice_payment_and_khata_flow(): void
    {
        $this->actingAs($this->admin);

        // 1. Create Customer
        $this->post(route('customers.store'), [
            'name' => 'Ahmed Raza Events',
            'phone' => '0300-5554443',
            'customer_type' => 'regular',
            'address' => 'Autobahn Road, Latifabad',
        ])->assertRedirect();

        $customer = Customer::query()->where('name', 'Ahmed Raza Events')->firstOrFail();

        // 2. Create Event
        $eventDate = now()->addDays(10)->format('Y-m-d');
        $this->post(route('events.store'), [
            'customer_id' => $customer->id,
            'event_type' => 'Walima Reception',
            'event_date' => $eventDate,
            'event_time' => '08:00 PM',
            'guests' => 250,
            'address' => 'Royal Marquee, Hyderabad',
            'status' => 'pending',
        ])->assertRedirect();

        $event = Event::query()->firstOrFail();
        $this->getJson(route('events.json', $event))->assertOk()->assertJsonFragment([
            'event_type' => 'Walima Reception',
            'guests' => 250,
        ]);

        // 3. Calendar view works
        $this->get(route('events.index', [
            'view' => 'calendar',
            'month' => now()->addDays(10)->format('Y-m'),
        ]))->assertOk()->assertSee('Walima Reception');

        // 4. Create Quotation (2 rows: qty-based + weight-based with addition)
        $this->post(route('quotations.store'), [
            'quotation_date' => now()->toDateString(),
            'valid_until' => now()->addDays(7)->toDateString(),
            'customer_id' => $customer->id,
            'event_id' => $event->id,
            'event_name' => $event->event_type,
            'event_date' => $eventDate,
            'event_time' => '08:00 PM',
            'guests' => 250,
            'event_address' => 'Royal Marquee, Hyderabad',
            'discount_amount' => 5000,
            'expected_advance' => 20000,
            'status' => 'approved',
            'items' => [
                ['row_number' => 1, 'description' => 'Chicken Sindhi Biryani', 'unit_price' => 1400, 'quantity' => null, 'weight' => '20 kg', 'addition_amount' => 1000], // 29000
                ['row_number' => 2, 'description' => 'Roghni Naan', 'unit_price' => 60, 'quantity' => 500, 'weight' => null, 'addition_amount' => 0], // 30000
                ['row_number' => 11, 'description' => 'Special Note', 'unit_price' => 0, 'quantity' => null, 'weight' => 'ABHI', 'addition_amount' => 500], // 500
            ],
        ])->assertRedirect();

        $quotation = Quotation::query()->firstOrFail();
        $this->assertEquals(59500.00, (float) $quotation->total_amount);
        $this->assertEquals(5000.00, (float) $quotation->discount_amount);
        $this->assertEquals(54500.00, (float) $quotation->subtotal_amount);

        // Print & PDF for Quotation
        $this->get(route('quotations.print', $quotation))->assertOk()->assertSee('MARHABA FOODS');
        $this->get(route('quotations.pdf', $quotation))->assertOk()->assertHeader('content-type', 'application/pdf');

        // 5. Convert Quotation to Invoice with Rs. 20,000 advance
        $this->post(route('quotations.convert', $quotation), [
            'invoice_date' => now()->toDateString(),
            'advance_amount' => 20000,
            'payment_method' => 'bank_transfer',
            'reference_no' => 'TXN-12345',
        ])->assertRedirect();

        $quotation->refresh();
        $event->refresh();
        $invoice = Invoice::query()->firstOrFail();

        $this->assertSame('converted', $quotation->status);
        $this->assertSame('confirmed', $event->status);
        $this->assertEquals(54500.00, (float) $invoice->subtotal_amount);
        $this->assertEquals(20000.00, (float) $invoice->paid_amount);
        $this->assertEquals(34500.00, (float) $invoice->balance_due);
        $this->assertSame('partially_paid', $invoice->payment_status);

        // 6. Prevent overpayment
        $this->post(route('payments.store'), [
            'invoice_id' => $invoice->id,
            'payment_date' => now()->toDateString(),
            'amount' => 40000,
            'payment_method' => 'cash',
            'payment_type' => 'partial',
        ])->assertSessionHasErrors('amount');

        // 7. Record partial + final payments
        $this->post(route('payments.store'), [
            'invoice_id' => $invoice->id,
            'payment_date' => now()->toDateString(),
            'amount' => 14500,
            'payment_method' => 'cash',
            'payment_type' => 'partial',
        ])->assertRedirect();

        $invoice->refresh();
        $this->assertEquals(34500.00, (float) $invoice->paid_amount);
        $this->assertEquals(20000.00, (float) $invoice->balance_due);
        $this->assertSame('partially_paid', $invoice->payment_status);

        $this->post(route('payments.store'), [
            'invoice_id' => $invoice->id,
            'payment_date' => now()->toDateString(),
            'amount' => 20000,
            'payment_method' => 'bank_transfer',
            'payment_type' => 'final',
        ])->assertRedirect();

        $invoice->refresh();
        $this->assertEquals(54500.00, (float) $invoice->paid_amount);
        $this->assertEquals(0.00, (float) $invoice->balance_due);
        $this->assertSame('paid', $invoice->payment_status);

        // Cannot delete invoice with payments
        $this->delete(route('invoices.destroy', $invoice))->assertSessionHas('error');

        // Invoice Print & PDF + Khata View & PDF + Payment Receipt & PDF
        $this->get(route('invoices.print', $invoice))->assertOk()->assertSee('HIZBULLAH');
        $this->get(route('invoices.pdf', $invoice))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('customers.khata', $customer))->assertOk()->assertSee('54,500.00');
        $this->get(route('customers.khata.pdf', $customer))->assertOk()->assertHeader('content-type', 'application/pdf');

        $payment = Payment::query()->firstOrFail();
        $this->get(route('payments.receipt', $payment))->assertOk()->assertSee($payment->receipt_number);
        $this->get(route('payments.receipt.pdf', $payment))->assertOk()->assertHeader('content-type', 'application/pdf');

        // 8. Delete one payment and confirm balance recalculates
        $this->delete(route('payments.destroy', $payment))->assertRedirect();
        $invoice->refresh();
        $this->assertEquals(34500.00, (float) $invoice->paid_amount);
        $this->assertEquals(20000.00, (float) $invoice->balance_due);
        $this->assertSame('partially_paid', $invoice->payment_status);

        // 9. Prevent editing invoice subtotal below recorded paid amount
        $this->put(route('invoices.update', $invoice), [
            'invoice_date' => now()->toDateString(),
            'customer_id' => $customer->id,
            'discount_amount' => 30000,
            'items' => [
                ['row_number' => 1, 'description' => 'Chicken Sindhi Biryani', 'unit_price' => 1400, 'quantity' => null, 'weight' => '20 kg', 'addition_amount' => 0],
            ],
        ])->assertSessionHasErrors('discount_amount');

        // 10. Reports & Dashboard reflect live data
        $this->get(route('dashboard'))->assertOk()->assertSee('34,500.00');
        foreach (['daily', 'monthly', 'yearly', 'events', 'customers', 'invoices', 'pending', 'completed', 'outstanding'] as $type) {
            $this->get(route('reports.index', ['type' => $type]))->assertOk();
        }

        // 11. Menu category & item CRUD
        $this->post(route('menu-categories.store'), ['name' => 'Live Tandoor', 'is_active' => 1])->assertRedirect();
        $category = MenuCategory::query()->where('name', 'Live Tandoor')->firstOrFail();
        $this->post(route('menu.store'), [
            'menu_category_id' => $category->id,
            'name' => 'Live Garlic Naan',
            'unit' => 'Per Piece',
            'default_price' => 90,
            'is_active' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('menu_items', ['name' => 'Live Garlic Naan']);
    }
}
