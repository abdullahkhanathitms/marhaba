@extends('layouts.app')

@section('title', "Receipt {$payment->receipt_number}")
@section('page_title', 'Payment Receipt')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i>Back to Payments</a>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('invoices.show', $payment->invoice) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-receipt-cutoff"></i>View Invoice</a>
        <a href="{{ route('payments.receipt.pdf', $payment) }}" class="btn btn-sm btn-soft-danger"><i class="bi bi-file-earmark-pdf-fill"></i>Download PDF</a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-primary"><i class="bi bi-printer-fill"></i>Print Receipt</button>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="text-center p-3 mb-3 rounded" style="background: #4472C4; color: #000; border: 1px solid #2f5597;">
                <h4 class="fw-bold mb-0" style="font-family: 'Times New Roman', Georgia, serif;">{{ $settings['business_name'] ?? 'MARHABA FOODS & CATERING' }}</h4>
                <div class="small fw-semibold">{{ $contactsLine }}</div>
            </div>

            <div class="text-center mb-3">
                <h6 class="fw-bold text-uppercase mb-0" style="letter-spacing: 2px; color: #2f5597;">Payment Receipt</h6>
            </div>

            <div class="row g-3 mb-4 small">
                <div class="col-6">
                    <div><span class="text-muted">Receipt No:</span> <strong>{{ $payment->receipt_number }}</strong></div>
                    <div><span class="text-muted">Invoice No:</span> <strong>{{ $payment->invoice?->invoice_number }}</strong></div>
                    <div><span class="text-muted">Received From:</span> <strong>{{ $payment->customer?->name }}</strong></div>
                    <div><span class="text-muted">Contact:</span> {{ $payment->customer?->phone }}</div>
                </div>
                <div class="col-6 text-end">
                    <div><span class="text-muted">Payment Date:</span> <strong>{{ $payment->payment_date?->format('d M Y') }}</strong></div>
                    <div><span class="text-muted">Method:</span> <strong>{{ $payment->method_label }}</strong></div>
                    <div><span class="text-muted">Type:</span> <strong>{{ $payment->type_label }}</strong></div>
                    @if($payment->reference_no)<div><span class="text-muted">Ref No:</span> {{ $payment->reference_no }}</div>@endif
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-bordered small">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Payment received towards Invoice {{ $payment->invoice?->invoice_number }} ({{ $payment->type_label }})@if($payment->notes)<br><span class="text-muted">{{ $payment->notes }}</span>@endif</td>
                            <td class="text-end fw-bold fs-6 text-success money">{{ $fmtMoney($payment->amount) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end">Invoice Sub Total</td>
                            <td class="text-end money">{{ $fmtMoney($payment->invoice?->subtotal_amount ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end">Total Paid to Date</td>
                            <td class="text-end money">{{ $fmtMoney($payment->invoice?->paid_amount ?? 0) }}</td>
                        </tr>
                        <tr class="table-light">
                            <td class="text-end fw-bold">Remaining Balance</td>
                            <td class="text-end fw-bold money {{ ($payment->invoice?->balance_due ?? 0) > 0 ? 'text-danger' : 'text-success' }}">{{ $fmtMoney($payment->invoice?->balance_due ?? 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between pt-4 small fw-semibold">
                <div>Received By: {{ $payment->receiver?->name ?? 'Staff' }}</div>
                <div>Signature: _______________________</div>
            </div>

            <div class="text-center p-2 mt-4 rounded small fw-bold" style="background: #9BC2E6; border: 1px solid #5b9bd5; color: #000;">
                Address: {{ $settings['business_address'] ?? 'Marhaba Foods Unit # 05, Latifabad, Hyderabad' }}
            </div>
        </div>
    </div>
</div>
@endsection
