<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Khata Statement — {{ $customer->name }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #111; margin: 0; }
        .banner { background: #4472C4; color: #000; text-align: center; padding: 8px; border: 1px solid #2f5597; }
        .banner h1 { margin: 0; font-family: 'Times New Roman', serif; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 4px 6px; }
        th { background: #9BC2E6; font-size: 10px; text-align: left; }
        .text-right { text-align: right; }
        .summary-box td { font-weight: bold; background: #eef4fb; }
        .footer { background: #9BC2E6; text-align: center; padding: 5px; margin-top: 14px; font-weight: bold; border: 1px solid #5b9bd5; }
    </style>
</head>
<body>
    @php $cur = trim($settings['currency_symbol'] ?? 'Rs.'); @endphp
    <div class="banner">
        <h1>{{ $settings['business_name'] ?? 'MARHABA FOODS & CATERING' }}</h1>
        <div style="font-weight:bold; font-size:10px; margin-top:2px;">{{ $contactsLine }}</div>
    </div>

    <div style="text-align:center; font-weight:bold; font-size:13px; margin:8px 0; color:#2f5597;">CUSTOMER KHATA / BILL-TO-BILL STATEMENT</div>

    <table style="margin-top:4px;">
        <tr>
            <td><strong>Customer:</strong> {{ $customer->name }}</td>
            <td><strong>Phone:</strong> {{ $customer->phone }}</td>
            <td class="text-right"><strong>Printed:</strong> {{ now()->format('d M Y') }}</td>
        </tr>
        <tr>
            <td colspan="3"><strong>Address:</strong> {{ $customer->address }}</td>
        </tr>
    </table>

    <table class="summary-box">
        <tr>
            <td>Total Bills: {{ $summary['total_bills'] }} ({{ $summary['cleared_bills'] }} Cleared)</td>
            <td class="text-right">Billed: {{ $cur }} {{ number_format($summary['total_billed'], 2) }}</td>
            <td class="text-right">Paid: {{ $cur }} {{ number_format($summary['total_paid'], 2) }}</td>
            <td class="text-right">Balance: {{ $cur }} {{ number_format($summary['outstanding'], 2) }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Ref No</th>
                <th>Particulars</th>
                <th>Method</th>
                <th class="text-right">Debit</th>
                <th class="text-right">Credit</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ledger as $row)
                <tr>
                    <td>{{ $row['date']->format('d/m/Y') }}</td>
                    <td>{{ $row['reference'] }}</td>
                    <td>{{ $row['description'] }}</td>
                    <td>{{ $row['payment_method'] ?? '-' }}</td>
                    <td class="text-right">{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '-' }}</td>
                    <td class="text-right">{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '-' }}</td>
                    <td class="text-right"><strong>{{ number_format($row['balance'], 2) }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">No transactions found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Address: {{ $settings['business_address'] ?? 'Marhaba Foods Unit # 05, Latifabad, Hyderabad' }}</div>
</body>
</html>
