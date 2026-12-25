<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\MenuItem;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\BillingCalculator;
use App\Services\NumberGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $status = trim((string) $request->string('status'));
        $dateFrom = trim((string) $request->string('date_from'));
        $dateTo = trim((string) $request->string('date_to'));

        $invoices = Invoice::query()
            ->with(['customer', 'event'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('event_name', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when(array_key_exists($status, Invoice::PAYMENT_STATUSES), fn ($query) => $query->where('payment_status', $status))
            ->when($dateFrom !== '', fn ($query) => $query->whereDate('invoice_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($query) => $query->whereDate('invoice_date', '<=', $dateTo))
            ->latest('invoice_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totals = [
            'billed' => (float) Invoice::query()->sum('subtotal_amount'),
            'paid' => (float) Invoice::query()->sum('paid_amount'),
            'outstanding' => (float) Invoice::query()->sum('balance_due'),
        ];

        return view('invoices.index', compact('invoices', 'search', 'status', 'dateFrom', 'dateTo', 'totals'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone', 'address']);
        $events = Event::query()->with('customer')->latest('event_date')->get();
        $menuItems = MenuItem::query()->with('category')->where('is_active', true)->orderBy('name')->get();
        $selectedCustomerId = $request->integer('customer_id') ?: null;
        $selectedEventId = $request->integer('event_id') ?: null;
        $selectedEvent = $selectedEventId ? $events->firstWhere('id', $selectedEventId) : null;
        $settings = Setting::allCached();

        return view('invoices.create', compact(
            'customers',
            'events',
            'menuItems',
            'selectedCustomerId',
            'selectedEvent',
            'settings',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateInvoice($request, true);
        $normalized = BillingCalculator::normalizeItems($validated['items'] ?? []);

        if (count($normalized['items']) === 0) {
            return back()->withInput()->withErrors(['items' => 'Please enter at least one menu item row for the invoice.']);
        }

        $totals = BillingCalculator::calculateDocumentTotals($normalized['total'], (float) ($validated['discount_amount'] ?? 0));
        $advance = round((float) ($validated['advance_amount'] ?? 0), 2);

        if ($advance > $totals['subtotal']) {
            return back()->withInput()->withErrors([
                'advance_amount' => 'Advance payment cannot exceed the invoice subtotal ('.Setting::formatMoney($totals['subtotal']).').',
            ]);
        }

        $invoice = DB::transaction(function () use ($request, $validated, $normalized, $totals, $advance): Invoice {
            $invoice = Invoice::query()->create([
                'invoice_number' => NumberGenerator::nextInvoiceNumber(),
                'invoice_date' => $validated['invoice_date'],
                'customer_id' => $validated['customer_id'],
                'event_id' => $validated['event_id'] ?? null,
                'event_name' => $validated['event_name'] ?? null,
                'event_date' => $validated['event_date'] ?? null,
                'event_time' => $validated['event_time'] ?? null,
                'guests' => (int) ($validated['guests'] ?? 0),
                'event_address' => $validated['event_address'] ?? null,
                'total_amount' => $totals['total'],
                'discount_amount' => $totals['discount'],
                'subtotal_amount' => $totals['subtotal'],
                'paid_amount' => 0,
                'balance_due' => $totals['subtotal'],
                'payment_status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            foreach ($normalized['items'] as $item) {
                $invoice->items()->create($item);
            }

            if ($advance > 0) {
                $invoice->payments()->create([
                    'receipt_number' => NumberGenerator::nextReceiptNumber(),
                    'customer_id' => $invoice->customer_id,
                    'payment_date' => $validated['invoice_date'],
                    'amount' => $advance,
                    'payment_method' => $validated['advance_payment_method'] ?? 'cash',
                    'payment_type' => $advance >= $totals['subtotal'] ? 'final' : 'advance',
                    'reference_no' => $validated['advance_reference_no'] ?? null,
                    'notes' => 'Initial advance recorded with invoice',
                    'received_by' => $request->user()->id,
                ]);
            }

            return BillingCalculator::syncInvoiceTotals($invoice);
        });

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} created successfully.");
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['customer', 'event', 'quotation', 'items', 'payments.receiver', 'creator']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        return view('invoices.show', compact('invoice', 'settings', 'contactsLine'));
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load(['items', 'payments']);
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone', 'address']);
        $events = Event::query()->with('customer')->latest('event_date')->get();
        $menuItems = MenuItem::query()->with('category')->where('is_active', true)->orderBy('name')->get();
        $settings = Setting::allCached();

        return view('invoices.edit', compact('invoice', 'customers', 'events', 'menuItems', 'settings'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $this->validateInvoice($request, false);
        $normalized = BillingCalculator::normalizeItems($validated['items'] ?? []);

        if (count($normalized['items']) === 0) {
            return back()->withInput()->withErrors(['items' => 'Please enter at least one menu item row for the invoice.']);
        }

        $totals = BillingCalculator::calculateDocumentTotals($normalized['total'], (float) ($validated['discount_amount'] ?? 0));
        $existingPaid = (float) $invoice->payments()->sum('amount');

        if ($totals['subtotal'] < $existingPaid) {
            return back()->withInput()->withErrors([
                'discount_amount' => 'Updated subtotal ('.Setting::formatMoney($totals['subtotal']).') cannot be less than already recorded payments ('.Setting::formatMoney($existingPaid).').',
            ]);
        }

        DB::transaction(function () use ($invoice, $validated, $normalized, $totals): void {
            $invoice->update([
                'invoice_date' => $validated['invoice_date'],
                'customer_id' => $validated['customer_id'],
                'event_id' => $validated['event_id'] ?? null,
                'event_name' => $validated['event_name'] ?? null,
                'event_date' => $validated['event_date'] ?? null,
                'event_time' => $validated['event_time'] ?? null,
                'guests' => (int) ($validated['guests'] ?? 0),
                'event_address' => $validated['event_address'] ?? null,
                'discount_amount' => $totals['discount'],
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($invoice->wasChanged('customer_id')) {
                $invoice->payments()->update(['customer_id' => $validated['customer_id']]);
            }

            $invoice->items()->delete();
            foreach ($normalized['items'] as $item) {
                $invoice->items()->create($item);
            }

            BillingCalculator::syncInvoiceTotals($invoice);
        });

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} updated successfully.");
    }

    public function printView(Invoice $invoice): View
    {
        $invoice->load(['customer', 'event', 'items', 'payments']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        return view('invoices.print', compact('invoice', 'settings', 'contactsLine'));
    }

    public function downloadPdf(Invoice $invoice): Response
    {
        $invoice->load(['customer', 'event', 'items', 'payments']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'settings', 'contactsLine'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        if ($invoice->payments()->exists()) {
            return back()->with('error', 'Cannot delete an invoice that has recorded payments. Void/delete its payments first.');
        }

        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', "Invoice {$invoice->invoice_number} deleted successfully.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateInvoice(Request $request, bool $allowAdvance): array
    {
        $rules = [
            'invoice_date' => ['required', 'date'],
            'customer_id' => ['required', 'exists:customers,id'],
            'event_id' => ['nullable', 'exists:events,id'],
            'event_name' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'event_time' => ['nullable', 'string', 'max:20'],
            'guests' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'event_address' => ['nullable', 'string', 'max:1000'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array'],
            'items.*.row_number' => ['nullable', 'integer', 'min:1', 'max:25'],
            'items.*.menu_item_id' => ['nullable', 'exists:menu_items,id'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.weight' => ['nullable', 'string', 'max:60'],
            'items.*.addition_amount' => ['nullable', 'numeric', 'min:0'],
        ];

        if ($allowAdvance) {
            $rules['advance_amount'] = ['nullable', 'numeric', 'min:0'];
            $rules['advance_payment_method'] = ['nullable', 'in:'.implode(',', array_keys(Payment::METHODS))];
            $rules['advance_reference_no'] = ['nullable', 'string', 'max:100'];
        }

        return $request->validate($rules);
    }
}
