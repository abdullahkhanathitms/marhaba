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
            background: #e9efee;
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
            border: 1px solid #cbd5d3;
            background: #fff;
            color: #0e1f1d;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.16s ease;
        }
        .print-btn:hover { background: #f0f5f4; }
        .print-btn-primary {
            background: #0f766e;
            color: #fff;
            border-color: #0f766e;
            box-shadow: 0 2px 6px rgba(15, 118, 110, 0.25);
        }
        .print-btn-primary:hover { background: #115e59; }
        .a4-sheet {
            max-width: 210mm;
            min-height: 280mm;
            margin: 0 auto;
            background: #fff;
            padding: 10mm 11mm;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(11, 34, 32, 0.12);
        }
        @page { size: A4 portrait; margin: 8mm; }
        @media print {
            body { background: #fff; padding: 0; }
            .print-toolbar { display: none !important; }
            .a4-sheet {
                max-width: 100%;
                min-height: auto;
                padding: 0;
                border-radius: 0;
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
