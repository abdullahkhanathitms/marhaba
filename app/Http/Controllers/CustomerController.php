<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $type = trim((string) $request->string('type'));

        $customers = Customer::query()
            ->withCount(['events', 'invoices'])
            ->withSum('invoices as total_billed_sum', 'subtotal_amount')
            ->withSum('invoices as outstanding_sum', 'balance_due')
            ->withSum('payments as total_paid_sum', 'amount')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('alternate_phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when(in_array($type, ['party', 'regular'], true), function ($query) use ($type): void {
                $query->where('customer_type', $type);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search', 'type'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'customer_type' => ['required', 'in:party,regular'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['created_by'] = $request->user()->id;

        $customer = Customer::query()->create($validated);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer): View
    {
        $customer->load([
            'events' => fn ($query) => $query->latest('event_date'),
            'quotations' => fn ($query) => $query->latest('quotation_date')->latest('id'),
            'invoices' => fn ($query) => $query->with('payments')->latest('invoice_date')->latest('id'),
            'payments' => fn ($query) => $query->with('invoice')->latest('payment_date')->latest('id'),
        ]);

        $summary = [
            'total_billed' => (float) $customer->invoices->sum('subtotal_amount'),
            'total_paid' => (float) $customer->payments->sum('amount'),
            'outstanding' => (float) $customer->invoices->sum('balance_due'),
            'paid_invoices' => $customer->invoices->where('payment_status', 'paid')->count(),
            'pending_invoices' => $customer->invoices->whereIn('payment_status', ['unpaid', 'partially_paid'])->count(),
        ];

        return view('customers.show', compact('customer', 'summary'));
    }

    public function khata(Customer $customer): View
    {
        $data = $this->buildKhataData($customer);

        return view('customers.khata', $data);
    }

    public function khataPdf(Customer $customer): Response
    {
        $data = $this->buildKhataData($customer);
        $data['settings'] = Setting::allCached();
        $data['contactsLine'] = Setting::contactsLine();

        $pdf = Pdf::loadView('customers.khata-pdf', $data)->setPaper('a4', 'portrait');
        $safeName = preg_replace('/[^A-Za-z0-9_-]+/', '-', $customer->name);

        return $pdf->download("khata-{$safeName}.pdf");
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'customer_type' => ['required', 'in:party,regular'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->invoices()->exists() || $customer->events()->exists() || $customer->payments()->exists()) {
            return back()->with('error', 'Cannot delete this customer because they have linked events, invoices, or payments.');
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildKhataData(Customer $customer): array
    {
        $invoices = Invoice::query()
            ->where('customer_id', $customer->id)
            ->with(['payments' => fn ($query) => $query->orderBy('payment_date')->orderBy('id')])
            ->orderBy('invoice_date')
            ->orderBy('id')
            ->get();

        $payments = Payment::query()
            ->where('customer_id', $customer->id)
            ->with('invoice')
            ->orderBy('payment_date')
            ->orderBy('id')
            ->get();

        $entries = collect();

        foreach ($invoices as $invoice) {
            $entries->push([
                'date' => $invoice->invoice_date,
                'sort_order' => 1,
                'id' => $invoice->id,
                'type' => 'invoice',
                'reference' => $invoice->invoice_number,
                'description' => trim('Bill - '.($invoice->event_name ?: 'Catering Order').($invoice->event_date ? ' ('.$invoice->event_date->format('d M Y').')' : '')),
                'debit' => (float) $invoice->subtotal_amount,
                'credit' => 0.0,
                'invoice_id' => $invoice->id,
                'payment_method' => null,
            ]);
        }

        foreach ($payments as $payment) {
            $entries->push([
                'date' => $payment->payment_date,
                'sort_order' => 2,
                'id' => $payment->id,
                'type' => 'payment',
                'reference' => $payment->receipt_number,
                'description' => trim($payment->type_label.' for '.($payment->invoice?->invoice_number ?? 'Invoice').($payment->reference_no ? " (Ref: {$payment->reference_no})" : '')),
                'debit' => 0.0,
                'credit' => (float) $payment->amount,
                'invoice_id' => $payment->invoice_id,
                'payment_method' => $payment->method_label,
            ]);
        }

        $running = 0.0;
        $ledger = $entries
            ->sortBy(fn (array $row): string => $row['date']->format('Y-m-d').'-'.$row['sort_order'].'-'.str_pad((string) $row['id'], 10, '0', STR_PAD_LEFT))
            ->values()
            ->map(function (array $row) use (&$running): array {
                $running = round($running + $row['debit'] - $row['credit'], 2);
                $row['balance'] = $running;

                return $row;
            });

        $summary = [
            'total_bills' => $invoices->count(),
            'cleared_bills' => $invoices->where('payment_status', 'paid')->count(),
            'pending_bills' => $invoices->whereIn('payment_status', ['unpaid', 'partially_paid'])->count(),
            'total_billed' => round((float) $invoices->sum('subtotal_amount'), 2),
            'total_paid' => round((float) $payments->sum('amount'), 2),
            'outstanding' => round((float) $invoices->sum('balance_due'), 2),
        ];

        return compact('customer', 'invoices', 'ledger', 'summary');
    }
}
