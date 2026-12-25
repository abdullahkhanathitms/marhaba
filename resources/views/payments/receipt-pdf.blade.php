<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt {{ $payment->receipt_number }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #111; margin: 0; }
        .banner { background: #4472C4; text-align: center; padding: 8px; border: 1px solid #2f5597; }
        .banner h1 { margin: 0; font-family: 'Times New Roman', serif; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; }
        .no-border td { border: 0; padding: 2px 4px; }
        .text-right { text-align: right; }
        .footer { background: #9BC2E6; text-align: center; padding: 5px; margin-top: 18px; font-weight: bold; border: 1px solid #5b9bd5; }
    </style>
</head>
<body>
    @php $cur = trim($settings['currency_symbol'] ?? 'Rs.'); @endphp
    <div class="banner">
        <h1>{{ $settings['business_name'] ?? 'MARHABA FOODS & CATERING' }}</h1>
        <div style="font-size:10px; font-weight:bold;">{{ $contactsLine }}</div>
    </div>
    <div style="text-align:center; font-weight:bold; letter-spacing:2px; margin:8px 0; color:#2f5597;">PAYMENT RECEIPT</div>

    <table class="no-border">
        <tr>
            <td><strong>Receipt No:</strong> {{ $payment->receipt_number }}</td>
            <td class="text-right"><strong>Date:</strong> {{ $payment->payment_date?->format('d M Y') }}</td>
        </tr>
        <tr>
            <td><strong>Invoice No:</strong> {{ $payment->invoice?->invoice_number }}</td>
            <td class="text-right"><strong>Method:</strong> {{ $payment->method_label }} ({{ $payment->type_label }})</td>
        </tr>
        <tr>
            <td><strong>Customer:</strong> {{ $payment->customer?->name }} ({{ $payment->customer?->phone }})</td>
            <td class="text-right"><strong>Ref No:</strong> {{ $payment->reference_no ?: '-' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr style="background:#9BC2E6;">
                <th style="text-align:left;">Description</th>
                <th class="text-right" style="width:180px;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Payment received for Invoice {{ $payment->invoice?->invoice_number }}@if($payment->notes) — {{ $payment->notes }}@endif</td>
                <td class="text-right"><strong>{{ $cur }} {{ number_format((float)$payment->amount, 2) }}</strong></td>
            </tr>
            <tr>
                <td class="text-right">Invoice Sub Total</td>
                <td class="text-right">{{ $cur }} {{ number_format((float)($payment->invoice?->subtotal_amount ?? 0), 2) }}</td>
            </tr>
            <tr>
                <td class="text-right">Total Paid</td>
                <td class="text-right">{{ $cur }} {{ number_format((float)($payment->invoice?->paid_amount ?? 0), 2) }}</td>
            </tr>
            <tr style="background:#eef4fb;">
                <td class="text-right"><strong>Remaining Balance</strong></td>
                <td class="text-right"><strong>{{ $cur }} {{ number_format((float)($payment->invoice?->balance_due ?? 0), 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <table class="no-border" style="margin-top:26px;">
        <tr>
            <td><strong>Received By:</strong> {{ $payment->receiver?->name ?? 'Staff' }}</td>
            <td class="text-right"><strong>Authorized Signature:</strong> ______________________</td>
        </tr>
    </table>

    <div class="footer">Address: {{ $settings['business_address'] ?? 'Marhaba Foods Unit # 05, Latifabad, Hyderabad' }}</div>
</body>
</html>
