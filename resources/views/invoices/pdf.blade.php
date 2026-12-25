<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 8mm; }
        body { margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #111; }
    </style>
</head>
<body>
    @include('partials.document-sheet', ['doc' => $invoice, 'docType' => 'INVOICE'])
</body>
</html>
