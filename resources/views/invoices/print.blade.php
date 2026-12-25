@extends('layouts.print')

@section('title', "Invoice {$invoice->invoice_number}")

@section('toolbar')
    <a href="{{ route('invoices.show', $invoice) }}" class="print-btn">Back</a>
    <a href="{{ route('invoices.pdf', $invoice) }}" class="print-btn">Download PDF</a>
@endsection

@section('content')
    @include('partials.document-sheet', ['doc' => $invoice, 'docType' => 'INVOICE'])
@endsection
