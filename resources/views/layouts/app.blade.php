<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\Setting::getValue('business_name', 'Marhaba Foods & Catering') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sb-width: 262px;
            --sb-bg: #0b2220;
            --sb-bg-2: #0f302d;
            --sb-hover: rgba(255, 255, 255, 0.08);
            --sb-text: #c9dbd8;

            /* Marhaba Emerald & Saffron Gold Theme */
            --brand: #0f766e;
            --brand-dark: #115e59;
            --brand-light: #14b8a6;
            --brand-soft: #ccfbf1;
            --brand-softer: #f0fdfa;
            --accent: #d97706;
            --accent-dark: #b45309;
            --accent-soft: #fef3c7;

            /* Bootstrap theme overrides */
            --bs-primary: #0f766e;
            --bs-primary-rgb: 15, 118, 110;
            --bs-link-color: #0f766e;
            --bs-link-hover-color: #115e59;
            --bs-link-color-rgb: 15, 118, 110;
            --bs-link-hover-color-rgb: 17, 94, 89;

            /* Neutrals */
            --canvas: #f3f6f5;
            --surface: #ffffff;
            --border: #dfe8e6;
            --text-main: #0e1f1d;
            --text-muted: #5c706c;

            /* Radius tokens */
            --r-btn: 10px;
            --r-icon: 9px;
            --r-input: 10px;
            --r-card: 16px;
            --r-pill: 999px;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--canvas);
            color: var(--text-main);
            font-size: 0.89rem;
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, h5, h6, .fw-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.015em;
        }
        a { color: var(--brand); }
        a:hover { color: var(--brand-dark); }
        .money, .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Sidebar */
        .app-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sb-width);
            background: linear-gradient(180deg, var(--sb-bg) 0%, var(--sb-bg-2) 100%);
            color: var(--sb-text);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.24s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 24px rgba(11, 34, 32, 0.14);
        }
        .sb-brand {
            padding: 1.2rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 0.78rem;
            text-decoration: none;
            color: #fff;
        }
        .sb-brand:hover { color: #fff; }
        .sb-brand-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #14b8a6 0%, #0f766e 60%, #d97706 140%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 1.15rem; color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(20, 184, 166, 0.32);
        }
        .sb-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.9rem 0.85rem;
        }
        .sb-nav::-webkit-scrollbar { width: 5px; }
        .sb-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 99px; }
        .sb-section {
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6b918c;
            padding: 0.9rem 0.7rem 0.38rem;
        }
        .sb-link {
            display: flex;
            align-items: center;
            gap: 0.72rem;
            padding: 0.58rem 0.8rem;
            border-radius: 11px;
            color: var(--sb-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.86rem;
            margin-bottom: 3px;
            transition: all 0.18s ease;
            border: 1px solid transparent;
            background: transparent;
            width: 100%;
            text-align: left;
            position: relative;
        }
        .sb-link i {
            font-size: 1.02rem;
            width: 28px; height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            color: #93bcb6;
            transition: all 0.18s ease;
            flex-shrink: 0;
        }
        .sb-link:hover {
            background: var(--sb-hover);
            color: #fff;
            transform: translateX(2px);
        }
        .sb-link:hover i {
            background: rgba(20, 184, 166, 0.2);
            color: #5eead4;
        }
        .sb-link.active {
            background: linear-gradient(90deg, rgba(20, 184, 166, 0.24) 0%, rgba(20, 184, 166, 0.08) 100%);
            border-color: rgba(45, 212, 191, 0.25);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 3px 0 0 #fbbf24;
        }
        .sb-link.active i {
            background: var(--brand);
            color: #fff;
            box-shadow: 0 2px 8px rgba(15, 118, 110, 0.45);
        }
        .sb-footer {
            padding: 0.85rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sb-logout {
            color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.18);
            background: rgba(239, 68, 68, 0.08);
        }
        .sb-logout i {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
        }
        .sb-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #fff;
            border-color: rgba(248, 113, 113, 0.35);
        }

        /* Main wrapper */
        .app-main {
            margin-left: var(--sb-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .app-topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            height: 66px;
            padding: 0 1.65rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .topbar-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-weight: 700;
            font-size: 1.04rem;
            color: var(--text-main);
        }
        .topbar-date {
            background: #f0f5f4;
            border: 1px solid var(--border);
            color: var(--text-muted);
            padding: 0.36rem 0.85rem;
            border-radius: var(--r-pill);
            font-size: 0.78rem;
            font-weight: 500;
        }
        .user-pill {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--r-pill);
            padding: 0.28rem 0.75rem 0.28rem 0.32rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.16s ease;
        }
        .user-pill:hover {
            background: var(--brand-softer);
            border-color: #99f6e4;
        }
        .user-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand), #14b8a6);
            color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.78rem;
            box-shadow: 0 2px 6px rgba(15, 118, 110, 0.25);
        }
        .app-content {
            flex: 1;
            padding: 1.5rem 1.65rem 2.25rem;
        }

        /* Page Hero Header */
        .page-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }
        .page-header h5 {
            font-weight: 700;
            font-size: 1.22rem;
            margin: 0;
            color: var(--text-main);
        }
        .page-header .subtitle {
            color: var(--text-muted);
            font-size: 0.83rem;
            margin-top: 0.18rem;
        }

        /* Cards */
        .card {
            border: 1px solid var(--border);
            border-radius: var(--r-card);
            box-shadow: 0 1px 2px rgba(14, 31, 29, 0.04), 0 6px 18px rgba(14, 31, 29, 0.025);
            background: var(--surface);
            transition: box-shadow 0.18s ease, transform 0.18s ease;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0.95rem 1.25rem;
            border-radius: var(--r-card) var(--r-card) 0 0 !important;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 0.92rem;
            color: var(--text-main);
        }
        .card-footer {
            border-top: 1px solid var(--border);
            border-radius: 0 0 var(--r-card) var(--r-card) !important;
            padding: 0.85rem 1.25rem;
        }
        .stat-card {
            padding: 1.15rem 1.25rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.85rem;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(14, 31, 29, 0.05), 0 12px 24px rgba(15, 118, 110, 0.07);
            border-color: #c5dad5;
        }
        .stat-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.4rem;
        }
        .stat-value {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.38rem;
            font-weight: 800;
            color: var(--text-main);
            line-height: 1.18;
            font-variant-numeric: tabular-nums;
        }
        .stat-sub {
            font-size: 0.76rem;
            color: var(--text-muted);
            margin-top: 0.3rem;
        }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-icon-emerald { background: #d1fae5; color: #047857; }
        .stat-icon-teal    { background: #ccfbf1; color: #0f766e; }
        .stat-icon-amber   { background: #fef3c7; color: #b45309; }
        .stat-icon-rose    { background: #fee2e2; color: #b91c1c; }
        .stat-icon-sky     { background: #e0f2fe; color: #0369a1; }
        .stat-icon-slate   { background: #eef2f1; color: #475569; }

        /* Badges */
        .badge {
            padding: 0.38em 0.78em;
            border-radius: var(--r-pill);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .badge-soft-primary   { background: #ccfbf1; color: #0f766e; }
        .badge-soft-success   { background: #d1fae5; color: #047857; }
        .badge-soft-warning   { background: #fef3c7; color: #b45309; }
        .badge-soft-danger    { background: #fee2e2; color: #b91c1c; }
        .badge-soft-info      { background: #e0f2fe; color: #0369a1; }
        .badge-soft-secondary { background: #eef2f1; color: #475569; }

        /* Modern Buttons */
        .btn {
            border-radius: var(--r-btn);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.42rem;
            transition: all 0.17s ease;
            letter-spacing: 0.005em;
        }
        .btn-sm {
            padding: 0.4rem 0.85rem;
            font-size: 0.8rem;
            border-radius: 9px;
            gap: 0.36rem;
        }
        .btn-lg {
            padding: 0.68rem 1.4rem;
            border-radius: 12px;
        }
        .btn:hover:not(:disabled) { transform: translateY(-1px); }
        .btn:active:not(:disabled) { transform: translateY(0); }

        .btn-primary {
            background: linear-gradient(135deg, #0f766e 0%, #0d6a63 100%);
            border-color: #0f766e;
            color: #fff;
            box-shadow: 0 2px 6px rgba(15, 118, 110, 0.28);
        }
        .btn-primary:hover, .btn-primary:focus {
            background: linear-gradient(135deg, #115e59 0%, #0f524e 100%);
            border-color: #115e59;
            color: #fff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.35);
        }
        .btn-accent {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            border-color: #d97706;
            color: #fff;
            box-shadow: 0 2px 6px rgba(217, 119, 6, 0.28);
        }
        .btn-accent:hover, .btn-accent:focus {
            background: linear-gradient(135deg, #b45309 0%, #92400e 100%);
            border-color: #b45309;
            color: #fff;
            box-shadow: 0 4px 12px rgba(180, 83, 9, 0.35);
        }
        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border-color: #059669;
            color: #fff;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.26);
        }
        .btn-success:hover, .btn-success:focus {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            border-color: #047857;
            color: #fff;
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.32);
        }
        .btn-danger {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border-color: #dc2626;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.24);
        }
        .btn-danger:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            border-color: #b91c1c;
        }
        .btn-outline-primary {
            color: var(--brand);
            border-color: #99d5cf;
            background: #fff;
        }
        .btn-outline-primary:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
            box-shadow: 0 3px 10px rgba(15, 118, 110, 0.22);
        }
        .btn-outline-success {
            color: #047857;
            border-color: #86efac;
            background: #fff;
        }
        .btn-outline-success:hover {
            background: #059669;
            border-color: #059669;
            color: #fff;
        }
        .btn-outline-danger {
            color: #be123c;
            border-color: #fda4af;
            background: #fff;
        }
        .btn-outline-danger:hover {
            background: #e11d48;
            border-color: #e11d48;
            color: #fff;
        }
        .btn-outline-secondary {
            color: #475569;
            border-color: #cbd5d3;
            background: #fff;
        }
        .btn-outline-secondary:hover {
            background: #eef2f1;
            border-color: #94a3a0;
            color: #0e1f1d;
        }
        .btn-light.border {
            background: #fff;
            border-color: var(--border) !important;
            color: #33413f;
        }
        .btn-light.border:hover {
            background: #f0f5f4;
            border-color: #bdd0cc !important;
            color: #0e1f1d;
        }

        /* Soft Pill Buttons */
        .btn-soft-primary {
            background: var(--brand-softer);
            color: var(--brand);
            border: 1px solid #99f6e4;
        }
        .btn-soft-primary:hover {
            background: var(--brand);
            color: #fff;
            border-color: var(--brand);
        }
        .btn-soft-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .btn-soft-success:hover {
            background: #059669;
            color: #fff;
            border-color: #059669;
        }
        .btn-soft-warning {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .btn-soft-warning:hover {
            background: #d97706;
            color: #fff;
            border-color: #d97706;
        }
        .btn-soft-danger {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .btn-soft-danger:hover {
            background: #dc2626;
            color: #fff;
            border-color: #dc2626;
        }

        /* Table Icon Action Buttons */
        .action-group {
            display: inline-flex;
            align-items: center;
            gap: 0.32rem;
        }
        .btn-icon {
            width: 31px;
            height: 31px;
            padding: 0;
            border-radius: var(--r-icon);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            border: 1px solid transparent;
            text-decoration: none;
            transition: all 0.16s ease;
            cursor: pointer;
        }
        .btn-icon:hover { transform: translateY(-1px); }
        .btn-icon-view {
            background: #f0fdfa; color: #0f766e; border-color: #99f6e4;
        }
        .btn-icon-view:hover {
            background: #0f766e; color: #fff; border-color: #0f766e;
            box-shadow: 0 3px 8px rgba(15, 118, 110, 0.25);
        }
        .btn-icon-edit {
            background: #fffbeb; color: #b45309; border-color: #fde68a;
        }
        .btn-icon-edit:hover {
            background: #d97706; color: #fff; border-color: #d97706;
            box-shadow: 0 3px 8px rgba(217, 119, 6, 0.25);
        }
        .btn-icon-delete {
            background: #fef2f2; color: #dc2626; border-color: #fecaca;
        }
        .btn-icon-delete:hover {
            background: #dc2626; color: #fff; border-color: #dc2626;
            box-shadow: 0 3px 8px rgba(220, 38, 38, 0.25);
        }
        .btn-icon-print {
            background: #f1f5f9; color: #334155; border-color: #cbd5e1;
        }
        .btn-icon-print:hover {
            background: #334155; color: #fff; border-color: #334155;
        }
        .btn-icon-pdf {
            background: #fff1f2; color: #be123c; border-color: #fecdd3;
        }
        .btn-icon-pdf:hover {
            background: #be123c; color: #fff; border-color: #be123c;
        }
        .btn-icon-pay {
            background: #ecfdf5; color: #047857; border-color: #a7f3d0;
        }
        .btn-icon-pay:hover {
            background: #059669; color: #fff; border-color: #059669;
            box-shadow: 0 3px 8px rgba(5, 150, 105, 0.25);
        }
        .btn-pill-sm {
            border-radius: var(--r-pill);
            padding: 0.28rem 0.72rem;
            font-size: 0.74rem;
            font-weight: 600;
            height: 31px;
        }
        .btn-group-pill > .btn:first-child { border-radius: 10px 0 0 10px; }
        .btn-group-pill > .btn:last-child  { border-radius: 0 10px 10px 0; }

        /* Tables */
        .table { margin-bottom: 0; }
        .table > thead > tr > th {
            font-size: 0.71rem;
            text-transform: uppercase;
            letter-spacing: 0.055em;
            color: var(--text-muted);
            font-weight: 700;
            background: #f5f9f8;
            border-bottom: 1px solid var(--border);
            padding: 0.78rem 1rem;
            white-space: nowrap;
        }
        .table > tbody > tr > td {
            padding: 0.78rem 1rem;
            vertical-align: middle;
            border-color: #eef3f2;
        }
        .table-hover > tbody > tr:hover > * {
            background-color: #f6fbfa;
        }

        /* Forms */
        .form-control, .form-select {
            border-color: #cfd9d7;
            border-radius: var(--r-input);
            font-size: 0.87rem;
            padding: 0.48rem 0.82rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-control-sm, .form-select-sm {
            border-radius: 9px;
            padding: 0.4rem 0.72rem;
            font-size: 0.83rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 0.22rem rgba(15, 118, 110, 0.15);
        }
        .form-check-input:checked {
            background-color: var(--brand);
            border-color: var(--brand);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.8rem;
            color: #314442;
            margin-bottom: 0.35rem;
        }
        .input-group-text {
            border-radius: var(--r-input);
            border-color: #cfd9d7;
            background: #f3f7f6;
            color: var(--text-muted);
            font-weight: 600;
        }

        /* Alerts & Modals */
        .alert {
            border-radius: 12px;
            border: 0;
            padding: 0.85rem 1.1rem;
            font-weight: 500;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border-left: 4px solid #059669; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border-left: 4px solid #dc2626; }
        .modal-content {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(11, 34, 32, 0.22);
        }
        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.35rem;
        }
        .modal-footer {
            border-top: 1px solid var(--border);
            padding: 0.85rem 1.35rem;
        }
        .dropdown-menu {
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 12px 32px rgba(14, 31, 29, 0.12);
            padding: 0.45rem;
        }
        .dropdown-item {
            border-radius: 9px;
            padding: 0.45rem 0.78rem;
            font-weight: 500;
        }
        .dropdown-item:hover { background: var(--brand-softer); color: var(--brand-dark); }

        /* Pagination */
        .pagination { gap: 4px; margin-bottom: 0; }
        .page-link {
            border-radius: 9px !important;
            border-color: var(--border);
            color: var(--text-main);
            font-weight: 500;
            font-size: 0.82rem;
            padding: 0.4rem 0.78rem;
        }
        .page-link:hover { background: var(--brand-softer); border-color: #99f6e4; color: var(--brand); }
        .page-item.active .page-link {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
            box-shadow: 0 2px 6px rgba(15, 118, 110, 0.25);
        }

        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 2.75rem 1.25rem;
            color: var(--text-muted);
        }
        .empty-state i {
            font-size: 2.3rem;
            color: #9dbab5;
            display: block;
            margin-bottom: 0.65rem;
        }

        .sb-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(11, 34, 32, 0.52);
            backdrop-filter: blur(2px);
            z-index: 1035;
        }
        @media (max-width: 991.98px) {
            .app-sidebar { transform: translateX(-100%); }
            .app-sidebar.open { transform: translateX(0); }
            .sb-backdrop.open { display: block; }
            .app-main { margin-left: 0; }
            .app-content { padding: 1rem; }
            .app-topbar { padding: 0 1rem; }
        }
        @media print {
            .app-sidebar, .app-topbar, .sb-backdrop, .no-print { display: none !important; }
            .app-main { margin-left: 0 !important; }
            .app-content { padding: 0 !important; }
            body { background: #fff !important; }
            .card { border: 0 !important; box-shadow: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sb-backdrop" id="sbBackdrop"></div>

    <aside class="app-sidebar" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="sb-brand">
            <div class="sb-brand-icon">M</div>
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate fw-display" style="font-size: 0.96rem; line-height: 1.2;">Marhaba Foods</div>
                <div class="text-truncate" style="font-size: 0.71rem; color: #8fb8b2;">&amp; Catering System</div>
            </div>
        </a>

        <nav class="sb-nav">
            <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
            </a>

            <div class="sb-section">Operations</div>
            <a href="{{ route('customers.index') }}" class="sb-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i><span>Customers</span>
            </a>
            <a href="{{ route('events.index') }}" class="sb-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event-fill"></i><span>Catering Events</span>
            </a>
            <a href="{{ route('menu.index') }}" class="sb-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
                <i class="bi bi-journal-richtext"></i><span>Menu Management</span>
            </a>

            <div class="sb-section">Billing &amp; Khata</div>
            <a href="{{ route('quotations.index') }}" class="sb-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i><span>Quotations</span>
            </a>
            <a href="{{ route('invoices.index') }}" class="sb-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff"></i><span>Invoices</span>
            </a>
            <a href="{{ route('payments.index') }}" class="sb-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i class="bi bi-wallet-fill"></i><span>Payments</span>
            </a>
            <a href="{{ route('reports.index') }}" class="sb-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i><span>Reports</span>
            </a>

            @if(auth()->user()->isAdmin())
                <div class="sb-section">Administration</div>
                <a href="{{ route('users.index') }}" class="sb-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i><span>User Management</span>
                </a>
                <a href="{{ route('settings.index') }}" class="sb-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i><span>Settings</span>
                </a>
            @endif
        </nav>

        <div class="sb-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sb-link sb-logout">
                    <i class="bi bi-box-arrow-left"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-icon btn-icon-print d-lg-none" type="button" id="sbToggle" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <div class="d-none d-sm-inline-flex align-items-center gap-2 topbar-date">
                    <i class="bi bi-calendar3 text-primary"></i>
                    <span>{{ now()->format('D, d M Y') }}</span>
                </div>
                <div class="dropdown">
                    <button class="user-pill" data-bs-toggle="dropdown" type="button">
                        <span class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="small fw-semibold d-none d-md-inline text-dark">{{ auth()->user()->name }}</span>
                        <span class="badge {{ auth()->user()->isAdmin() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                            {{ auth()->user()->role?->name ?? 'User' }}
                        </span>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2">
                            <div class="fw-bold small">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item small" href="{{ route('settings.index') }}"><i class="bi bi-gear-fill me-2 text-primary"></i>Settings</a></li>
                            <li><a class="dropdown-item small" href="{{ route('users.index') }}"><i class="bi bi-people-fill me-2 text-primary"></i>User Management</a></li>
                        @endif
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item small text-danger"><i class="bi bi-box-arrow-left me-2"></i>Sign out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="app-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm no-print" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Please fix the following issues:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width:54px;height:54px;">
                        <i class="bi bi-trash3-fill fs-4"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Confirm Delete</h6>
                    <p class="text-muted small mb-3" id="confirmDeleteText">Are you sure you want to delete this record?</p>
                    <form method="POST" id="confirmDeleteForm">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-danger px-3"><i class="bi bi-trash3"></i>Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sb = document.getElementById('appSidebar');
            const bd = document.getElementById('sbBackdrop');
            const toggle = document.getElementById('sbToggle');
            if (toggle && sb && bd) {
                toggle.addEventListener('click', () => {
                    sb.classList.toggle('open');
                    bd.classList.toggle('open');
                });
                bd.addEventListener('click', () => {
                    sb.classList.remove('open');
                    bd.classList.remove('open');
                });
            }

            const modalEl = document.getElementById('confirmDeleteModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                const form = document.getElementById('confirmDeleteForm');
                const text = document.getElementById('confirmDeleteText');
                document.addEventListener('click', (e) => {
                    const btn = e.target.closest('[data-delete-url]');
                    if (!btn) return;
                    e.preventDefault();
                    form.action = btn.getAttribute('data-delete-url');
                    text.textContent = btn.getAttribute('data-delete-message') || 'Are you sure you want to delete this record? This action cannot be undone.';
                    modal.show();
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
