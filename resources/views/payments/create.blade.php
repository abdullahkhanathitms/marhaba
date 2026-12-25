@extends('layouts.app')

@section('title', 'Record Payment')
@section('page_title', 'Record Payment')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Record Invoice Payment</span>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light border">Back</a>
            </div>
            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <div class="card-body">
                    @if($invoices->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-check-circle text-success"></i>
                            <div class="fw-medium mb-1">All invoices are currently settled!</div>
                            <div class="small">Create a new invoice to record payments against it.</div>
                        </div>
                    @else
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Select Invoice <span class="text-danger">*</span></label>
                                <select name="invoice_id" id="paymentInvoiceSelect" class="form-select" required>
                                    <option value="">-- Choose Unpaid / Partial Invoice --</option>
                                    @foreach($invoices as $inv)
                                        <option value="{{ $inv->id }}"
                                            data-balance="{{ (float)$inv->balance_due }}"
                                            data-subtotal="{{ (float)$inv->subtotal_amount }}"
                                            data-paid="{{ (float)$inv->paid_amount }}"
                                            data-customer="{{ $inv->customer?->name }}"
                                            @selected((string)old('invoice_id', $selectedInvoiceId) === (string)$inv->id)>
                                            {{ $inv->invoice_number }} — {{ $inv->customer?->name }} (Due: {{ $fmtMoney($inv->balance_due) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12" id="invoiceBalanceBanner" style="display: none;">
                                <div class="p-3 bg-light rounded border d-flex flex-wrap justify-content-between gap-2 small">
                                    <div><span class="text-muted">Customer:</span> <strong id="balCustomer"></strong></div>
                                    <div><span class="text-muted">Sub Total:</span> <strong id="balSubtotal"></strong></div>
                                    <div><span class="text-muted">Already Paid:</span> <strong class="text-success" id="balPaid"></strong></div>
                                    <div><span class="text-muted">Remaining:</span> <strong class="text-danger" id="balRemaining"></strong></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Amount ({{ \App\Models\Setting::getValue('currency_symbol', 'Rs.') }}) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0.01" name="amount" id="paymentAmountInput" value="{{ old('amount') }}" class="form-control tabular-nums" required>
                                    <button type="button" class="btn btn-soft-primary btn-sm px-3" id="fillFullBtn"><i class="bi bi-check2-all"></i>Full Due</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-select" required>
                                    @foreach(\App\Models\Payment::METHODS as $val => $label)
                                        <option value="{{ $val }}" @selected(old('payment_method', 'cash') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Type <span class="text-danger">*</span></label>
                                <select name="payment_type" class="form-select" required>
                                    @foreach(\App\Models\Payment::TYPES as $val => $label)
                                        <option value="{{ $val }}" @selected(old('payment_type', 'partial') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Reference No (Bank Slip / Transaction ID)</label>
                                <input type="text" name="reference_no" value="{{ old('reference_no') }}" class="form-control" placeholder="Optional">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" rows="2" class="form-control" placeholder="Optional remarks">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    @endif
                </div>
                @if($invoices->isNotEmpty())
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-accent px-4"><i class="bi bi-check-circle-fill"></i>Record Payment</button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const sel = document.getElementById('paymentInvoiceSelect');
    const amt = document.getElementById('paymentAmountInput');
    const banner = document.getElementById('invoiceBalanceBanner');
    const fillBtn = document.getElementById('fillFullBtn');
    const cur = @json(trim(\App\Models\Setting::getValue('currency_symbol', 'Rs.')));
    if (!sel) return;

    const fmt = (n) => `${cur} ${Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    function updateBanner() {
        const opt = sel.options[sel.selectedIndex];
        if (!opt || !opt.value) { banner.style.display = 'none'; return; }
        banner.style.display = 'block';
        document.getElementById('balCustomer').textContent = opt.dataset.customer || '';
        document.getElementById('balSubtotal').textContent = fmt(opt.dataset.subtotal);
        document.getElementById('balPaid').textContent = fmt(opt.dataset.paid);
        document.getElementById('balRemaining').textContent = fmt(opt.dataset.balance);
        amt.max = opt.dataset.balance;
    }

    sel.addEventListener('change', updateBanner);
    fillBtn.addEventListener('click', () => {
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.value) amt.value = Number(opt.dataset.balance).toFixed(2);
    });
    updateBanner();
})();
</script>
@endpush
