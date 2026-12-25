<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Print Document')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 18px;
            background: #e2e8f0;
            font-family: Arial, Helvetica, sans-serif;
            color: #0f172a;
        }
        .print-toolbar {
            max-width: 210mm;
            margin: 0 auto 14px;
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            align-items: center;
        }
        .print-btn {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #0f172a;
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .print-btn-primary {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }
        .a4-sheet {
            max-width: 210mm;
            min-height: 280mm;
            margin: 0 auto;
            background: #fff;
            padding: 10mm 11mm;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.12);
        }
        @page { size: A4 portrait; margin: 8mm; }
        @media print {
            body { background: #fff; padding: 0; }
            .print-toolbar { display: none !important; }
            .a4-sheet {
                max-width: 100%;
                min-height: auto;
                padding: 0;
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="print-toolbar">
        @yield('toolbar')
        <button type="button" class="print-btn print-btn-primary" onclick="window.print()">Print</button>
    </div>
    <div class="a4-sheet">
        @yield('content')
    </div>
</body>
</html>
