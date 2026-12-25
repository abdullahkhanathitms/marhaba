@extends('layouts.print')

@section('title', "Quotation {$quotation->quotation_number}")

@section('toolbar')
    <a href="{{ route('quotations.show', $quotation) }}" class="print-btn">Back</a>
    <a href="{{ route('quotations.pdf', $quotation) }}" class="print-btn">Download PDF</a>
@endsection

@section('content')
    @include('partials.document-sheet', ['doc' => $quotation, 'docType' => 'QUOTATION'])
@endsection
