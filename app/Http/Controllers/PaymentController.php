<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\BillingCalculator;
use App\Services\NumberGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $method = trim((string) $request->string('method'));
        $type = trim((string) $request->string('type'));
        $dateFrom = trim((string) $request->string('date_from'));
        $dateTo = trim((string) $request->string('date_to'));

        $payments = Payment::query()
            ->with(['invoice', 'customer', 'receiver'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('receipt_number', 'like', "%{$search}%")
                        ->orWhere('reference_no', 'like', "%{$search}%")
                        ->orWhereHas('invoice', fn ($inv) => $inv->where('invoice_number', 'like', "%{$search}%"))
                        ->orWhereHas('customer', fn ($cust) => $cust->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
                });
            })
            ->when(array_key_exists($method, Payment::METHODS), fn ($query) => $query->where('payment_method', $method))
            ->when(array_key_exists($type, Payment::TYPES), fn ($query) => $query->where('payment_type', $type))
            ->when($dateFrom !== '', fn ($query) => $query->whereDate('payment_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($query) => $query->whereDate('payment_date', '<=', $dateTo))
            ->latest('payment_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'total_received' => (float) Payment::query()->sum('amount'),
            'advance_total' => (float) Payment::query()->where('payment_type', 'advance')->sum('amount'),
            'outstanding_total' => (float) Invoice::query()->sum('balance_due'),
        ];

        $unpaidInvoices = Invoice::query()
            ->with('customer')
            ->where('balance_due', '>', 0)
            ->orderBy('invoice_date')
            ->get();

        return view('payments.index', compact(
            'payments',
            'summary',
            'unpaidInvoices',
            'search',
            'method',
            'type',
            'dateFrom',
            'dateTo',
        ));
    }

    public function create(Request $request): View
    {
        $selectedInvoiceId = $request->integer('invoice_id') ?: null;
        $invoices = Invoice::query()
            ->with('customer')
            ->where('balance_due', '>', 0)
            ->orderByDesc('invoice_date')
            ->get();

        return view('payments.create', compact('invoices', 'selectedInvoiceId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invoice_id' => ['required', 'exists:invoices,id'],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'in:'.implode(',', array_keys(Payment::METHODS))],
            'payment_type' => ['required', 'in:'.implode(',', array_keys(Payment::TYPES))],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payment = DB::transaction(function () use ($request, $validated): Payment {
            /** @var Invoice $invoice */
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($validated['invoice_id']);
            $invoice = BillingCalculator::syncInvoiceTotals($invoice);

            $amount = round((float) $validated['amount'], 2);
            $outstanding = (float) $invoice->balance_due;

            if ($amount > $outstanding + 0.001) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount cannot exceed the remaining balance of '.Setting::formatMoney($outstanding).'.',
                ]);
            }

            $paymentType = $validated['payment_type'];
            if ($amount >= $outstanding && $paymentType === 'partial') {
                $paymentType = 'final';
            }

            $payment = $invoice->payments()->create([
                'receipt_number' => NumberGenerator::nextReceiptNumber(),
                'customer_id' => $invoice->customer_id,
                'payment_date' => $validated['payment_date'],
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'payment_type' => $paymentType,
                'reference_no' => $validated['reference_no'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'received_by' => $request->user()->id,
            ]);

            BillingCalculator::syncInvoiceTotals($invoice);

            return $payment;
        });

        return redirect()
            ->route('payments.receipt', $payment)
            ->with('success', "Payment {$payment->receipt_number} recorded successfully.");
    }

    public function receipt(Payment $payment): View
    {
        $payment->load(['invoice', 'customer', 'receiver']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        return view('payments.receipt', compact('payment', 'settings', 'contactsLine'));
    }

    public function receiptPdf(Payment $payment): Response
    {
        $payment->load(['invoice', 'customer', 'receiver']);
        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        $pdf = Pdf::loadView('payments.receipt-pdf', compact('payment', 'settings', 'contactsLine'))
            ->setPaper('a5', 'landscape');

        return $pdf->download("receipt-{$payment->receipt_number}.pdf");
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment): void {
            $invoice = Invoice::query()->lockForUpdate()->find($payment->invoice_id);
            $payment->delete();

            if ($invoice) {
                BillingCalculator::syncInvoiceTotals($invoice);
            }
        });

        return back()->with('success', "Payment {$payment->receipt_number} deleted and invoice balance recalculated.");
    }
}
