<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation {{ $quotation->quotation_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 8mm; }
        body { margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #111; }
    </style>
</head>
<body>
    @include('partials.document-sheet', ['doc' => $quotation, 'docType' => 'QUOTATION'])
</body>
</html>
