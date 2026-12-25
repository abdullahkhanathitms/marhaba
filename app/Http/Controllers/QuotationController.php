<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\MenuItem;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Setting;
use App\Services\BillingCalculator;
use App\Services\NumberGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $status = trim((string) $request->string('status'));

        $quotations = Quotation::query()
            ->with(['customer', 'event', 'invoice'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('quotation_number', 'like', "%{$search}%")
                        ->orWhere('event_name', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when(array_key_exists($status, Quotation::STATUSES), fn ($query) => $query->where('status', $status))
            ->latest('quotation_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('quotations.index', compact('quotations', 'search', 'status'));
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

        return view('quotations.create', compact(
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
        $validated = $this->validateQuotation($request);
        $normalized = BillingCalculator::normalizeItems($validated['items'] ?? []);

        if (count($normalized['items']) === 0) {
            return back()->withInput()->withErrors(['items' => 'Please enter at least one menu item row for the quotation.']);
        }

        $totals = BillingCalculator::calculateDocumentTotals($normalized['total'], (float) ($validated['discount_amount'] ?? 0));
        $expectedAdvance = min(max(0.0, round((float) ($validated['expected_advance'] ?? 0), 2)), $totals['subtotal']);

        $quotation = DB::transaction(function () use ($request, $validated, $normalized, $totals, $expectedAdvance): Quotation {
            $quotation = Quotation::query()->create([
                'quotation_number' => NumberGenerator::nextQuotationNumber(),
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'] ?? null,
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
                'expected_advance' => $expectedAdvance,
                'status' => $validated['status'] ?? 'draft',
                'notes' => $validated['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            foreach ($normalized['items'] as $item) {
                $quotation->items()->create($item);
            }

            return $quotation;
        });

        return redirect()
            ->route('quotations.show', $quotation)
            ->with('success', "Quotation {$quotation->quotation_number} created successfully.");
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load(['customer', 'event', 'items', 'invoice', 'creator']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        return view('quotations.show', compact('quotation', 'settings', 'contactsLine'));
    }

    public function edit(Quotation $quotation): View|RedirectResponse
    {
        if ($quotation->status === 'converted') {
            return redirect()
                ->route('quotations.show', $quotation)
                ->with('error', 'Converted quotations cannot be edited. Edit the linked invoice instead.');
        }

        $quotation->load('items');
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone', 'address']);
        $events = Event::query()->with('customer')->latest('event_date')->get();
        $menuItems = MenuItem::query()->with('category')->where('is_active', true)->orderBy('name')->get();
        $settings = Setting::allCached();

        return view('quotations.edit', compact('quotation', 'customers', 'events', 'menuItems', 'settings'));
    }

    public function update(Request $request, Quotation $quotation): RedirectResponse
    {
        if ($quotation->status === 'converted') {
            return back()->with('error', 'Converted quotations cannot be modified.');
        }

        $validated = $this->validateQuotation($request);
        $normalized = BillingCalculator::normalizeItems($validated['items'] ?? []);

        if (count($normalized['items']) === 0) {
            return back()->withInput()->withErrors(['items' => 'Please enter at least one menu item row for the quotation.']);
        }

        $totals = BillingCalculator::calculateDocumentTotals($normalized['total'], (float) ($validated['discount_amount'] ?? 0));
        $expectedAdvance = min(max(0.0, round((float) ($validated['expected_advance'] ?? 0), 2)), $totals['subtotal']);

        DB::transaction(function () use ($quotation, $validated, $normalized, $totals, $expectedAdvance): void {
            $quotation->update([
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'] ?? null,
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
                'expected_advance' => $expectedAdvance,
                'status' => $validated['status'] ?? $quotation->status,
                'notes' => $validated['notes'] ?? null,
            ]);

            $quotation->items()->delete();
            foreach ($normalized['items'] as $item) {
                $quotation->items()->create($item);
            }
        });

        return redirect()
            ->route('quotations.show', $quotation)
            ->with('success', "Quotation {$quotation->quotation_number} updated successfully.");
    }

    public function printView(Quotation $quotation): View
    {
        $quotation->load(['customer', 'event', 'items']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        return view('quotations.print', compact('quotation', 'settings', 'contactsLine'));
    }

    public function downloadPdf(Quotation $quotation): Response
    {
        $quotation->load(['customer', 'event', 'items']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        $pdf = Pdf::loadView('quotations.pdf', compact('quotation', 'settings', 'contactsLine'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("quotation-{$quotation->quotation_number}.pdf");
    }

    public function convert(Request $request, Quotation $quotation): RedirectResponse
    {
        if ($quotation->status === 'converted' || $quotation->invoice()->exists()) {
            return redirect()
                ->route('quotations.show', $quotation)
                ->with('error', 'This quotation has already been converted to an invoice.');
        }

        if ($quotation->status === 'cancelled') {
            return back()->with('error', 'Cancelled quotations cannot be converted to an invoice.');
        }

        $validated = $request->validate([
            'invoice_date' => ['required', 'date'],
            'advance_amount' => ['nullable', 'numeric', 'min:0', 'max:'.max(0, (float) $quotation->subtotal_amount)],
            'payment_method' => ['required_with:advance_amount', 'nullable', 'in:'.implode(',', array_keys(Payment::METHODS))],
            'reference_no' => ['nullable', 'string', 'max:100'],
        ]);

        $invoice = DB::transaction(function () use ($request, $quotation, $validated): Invoice {
            $quotation->load('items');

            $eventId = $quotation->event_id;
            if ($eventId) {
                Event::query()->whereKey($eventId)->where('status', 'pending')->update(['status' => 'confirmed']);
            } elseif ($quotation->event_date && $quotation->event_name) {
                $event = Event::query()->create([
                    'customer_id' => $quotation->customer_id,
                    'event_type' => $quotation->event_name,
                    'event_date' => $quotation->event_date,
                    'event_time' => $quotation->event_time,
                    'guests' => $quotation->guests,
                    'address' => $quotation->event_address ?: ($quotation->customer?->address ?? 'TBD'),
                    'status' => 'confirmed',
                    'created_by' => $request->user()->id,
                ]);
                $eventId = $event->id;
                $quotation->update(['event_id' => $eventId]);
            }

            $invoice = Invoice::query()->create([
                'invoice_number' => NumberGenerator::nextInvoiceNumber(),
                'invoice_date' => $validated['invoice_date'],
                'customer_id' => $quotation->customer_id,
                'event_id' => $eventId,
                'quotation_id' => $quotation->id,
                'event_name' => $quotation->event_name,
                'event_date' => $quotation->event_date,
                'event_time' => $quotation->event_time,
                'guests' => $quotation->guests,
                'event_address' => $quotation->event_address,
                'total_amount' => $quotation->total_amount,
                'discount_amount' => $quotation->discount_amount,
                'subtotal_amount' => $quotation->subtotal_amount,
                'paid_amount' => 0,
                'balance_due' => $quotation->subtotal_amount,
                'payment_status' => 'unpaid',
                'notes' => $quotation->notes,
                'created_by' => $request->user()->id,
            ]);

            foreach ($quotation->items as $item) {
                $invoice->items()->create([
                    'row_number' => $item->row_number,
                    'menu_item_id' => $item->menu_item_id,
                    'description' => $item->description,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'weight' => $item->weight,
                    'addition_amount' => $item->addition_amount,
                    'line_amount' => $item->line_amount,
                ]);
            }

            $advance = round((float) ($validated['advance_amount'] ?? 0), 2);
            if ($advance > 0) {
                $invoice->payments()->create([
                    'receipt_number' => NumberGenerator::nextReceiptNumber(),
                    'customer_id' => $invoice->customer_id,
                    'payment_date' => $validated['invoice_date'],
                    'amount' => $advance,
                    'payment_method' => $validated['payment_method'] ?: 'cash',
                    'payment_type' => $advance >= (float) $invoice->subtotal_amount ? 'final' : 'advance',
                    'reference_no' => $validated['reference_no'] ?? null,
                    'notes' => "Advance received on converting {$quotation->quotation_number}",
                    'received_by' => $request->user()->id,
                ]);
            }

            BillingCalculator::syncInvoiceTotals($invoice);

            $quotation->update(['status' => 'converted']);

            return $invoice;
        });

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', "Quotation {$quotation->quotation_number} converted to Invoice {$invoice->invoice_number}.");
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        if ($quotation->status === 'converted' || $quotation->invoice()->exists()) {
            return back()->with('error', 'Cannot delete a quotation that has already been converted to an invoice.');
        }

        $quotation->delete();

        return redirect()
            ->route('quotations.index')
            ->with('success', 'Quotation deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateQuotation(Request $request): array
    {
        return $request->validate([
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:quotation_date'],
            'customer_id' => ['required', 'exists:customers,id'],
            'event_id' => ['nullable', 'exists:events,id'],
            'event_name' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'event_time' => ['nullable', 'string', 'max:20'],
            'guests' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'event_address' => ['nullable', 'string', 'max:1000'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'expected_advance' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,sent,approved,cancelled'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array'],
            'items.*.row_number' => ['nullable', 'integer', 'min:1', 'max:25'],
            'items.*.menu_item_id' => ['nullable', 'exists:menu_items,id'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.weight' => ['nullable', 'string', 'max:60'],
            'items.*.addition_amount' => ['nullable', 'numeric', 'min:0'],
        ]);
    }
}
