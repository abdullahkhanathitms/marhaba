@extends('layouts.app')

@section('title', 'Settings')
@section('page_title', 'Business & Invoice Settings')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear text-primary me-2"></i>Marhaba Foods &amp; Catering Configuration</div>
            <form method="POST" action="{{ route('settings.update') }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <h6 class="fw-bold text-muted text-uppercase small mb-3">Business Identity (Printed on Invoices, Quotations &amp; Receipts)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label">Business Name <span class="text-danger">*</span></label>
                            <input type="text" name="business_name" value="{{ old('business_name', $settings['business_name'] ?? '') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6"><label class="form-label">Contact 1 Name</label><input type="text" name="contact_1_name" value="{{ old('contact_1_name', $settings['contact_1_name'] ?? '') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Contact 1 Phone</label><input type="text" name="contact_1_phone" value="{{ old('contact_1_phone', $settings['contact_1_phone'] ?? '') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Contact 2 Name</label><input type="text" name="contact_2_name" value="{{ old('contact_2_name', $settings['contact_2_name'] ?? '') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Contact 2 Phone</label><input type="text" name="contact_2_phone" value="{{ old('contact_2_phone', $settings['contact_2_phone'] ?? '') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Contact 3 Name</label><input type="text" name="contact_3_name" value="{{ old('contact_3_name', $settings['contact_3_name'] ?? '') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Contact 3 Phone</label><input type="text" name="contact_3_phone" value="{{ old('contact_3_phone', $settings['contact_3_phone'] ?? '') }}" class="form-control"></div>
                        <div class="col-12">
                            <label class="form-label">Business Address <span class="text-danger">*</span></label>
                            <input type="text" name="business_address" value="{{ old('business_address', $settings['business_address'] ?? '') }}" class="form-control" required>
                        </div>
                    </div>

                    <h6 class="fw-bold text-muted text-uppercase small mb-3">Numbering, Currency &amp; Signatures</h6>
                    <div class="row g-3">
                        <div class="col-md-3"><label class="form-label">Currency Symbol</label><input type="text" name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? 'Rs.') }}" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Currency Code</label><input type="text" name="currency_code" value="{{ old('currency_code', $settings['currency_code'] ?? 'PKR') }}" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Left Signature Label</label><input type="text" name="signature_left_label" value="{{ old('signature_left_label', $settings['signature_left_label'] ?? 'CEO') }}" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Right Signature Label</label><input type="text" name="signature_right_label" value="{{ old('signature_right_label', $settings['signature_right_label'] ?? 'HIZBULLAH') }}" class="form-control" required></div>

                        <div class="col-md-3"><label class="form-label">Invoice Prefix</label><input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $settings['invoice_prefix'] ?? 'INV-') }}" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">Next Invoice #</label><input type="number" min="1" name="invoice_next_number" value="{{ old('invoice_next_number', $settings['invoice_next_number'] ?? 1) }}" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Quotation Prefix</label><input type="text" name="quotation_prefix" value="{{ old('quotation_prefix', $settings['quotation_prefix'] ?? 'QTN-') }}" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">Next Quotation #</label><input type="number" min="1" name="quotation_next_number" value="{{ old('quotation_next_number', $settings['quotation_next_number'] ?? 1) }}" class="form-control" required></div>

                        <div class="col-md-3"><label class="form-label">Receipt Prefix</label><input type="text" name="receipt_prefix" value="{{ old('receipt_prefix', $settings['receipt_prefix'] ?? 'RCP-') }}" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">Next Receipt #</label><input type="number" min="1" name="receipt_next_number" value="{{ old('receipt_next_number', $settings['receipt_next_number'] ?? 1) }}" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Printable Rows</label><input type="number" min="10" max="25" name="invoice_rows" value="{{ old('invoice_rows', $settings['invoice_rows'] ?? 25) }}" class="form-control" required></div>
                        <div class="col-12"><label class="form-label">Footer Note</label><input type="text" name="invoice_footer_note" value="{{ old('invoice_footer_note', $settings['invoice_footer_note'] ?? '') }}" class="form-control"></div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle-fill"></i>Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
