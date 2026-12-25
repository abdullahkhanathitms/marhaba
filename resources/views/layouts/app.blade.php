<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\Setting::getValue('business_name', 'Marhaba Foods & Catering') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sb-width: 252px;
            --sb-bg: #0f172a;
            --sb-hover: #1e293b;
            --sb-text: #cbd5e1;
            --brand: #2563eb;
            --brand-dark: #1d4ed8;
            --canvas: #f4f6f9;
            --border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--canvas);
            color: var(--text-main);
            font-size: 0.9rem;
            margin: 0;
        }
        .money, .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Sidebar */
        .app-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sb-width);
            background: var(--sb-bg);
            color: var(--sb-text);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.22s ease;
        }
        .sb-brand {
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: #fff;
        }
        .sb-brand-icon {
            width: 36px; height: 36px;
            border-radius: 9px;
            background: var(--brand);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1rem; color: #fff;
            flex-shrink: 0;
        }
        .sb-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.85rem 0.75rem;
        }
        .sb-section {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            padding: 0.75rem 0.65rem 0.35rem;
        }
        .sb-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.56rem 0.75rem;
            border-radius: 8px;
            color: var(--sb-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.87rem;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
            border: 0;
            background: transparent;
            width: 100%;
            text-align: left;
        }
        .sb-link i { font-size: 1rem; opacity: 0.85; width: 1.15rem; text-align: center; }
        .sb-link:hover { background: var(--sb-hover); color: #fff; }
        .sb-link.active {
            background: rgba(37, 99, 235, 0.2);
            color: #fff;
            box-shadow: inset 3px 0 0 var(--brand);
        }
        .sb-link.active i { color: #60a5fa; opacity: 1; }
        .sb-footer {
            padding: 0.75rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Main wrapper */
        .app-main {
            margin-left: var(--sb-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .app-topbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            height: 60px;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .app-content {
            flex: 1;
            padding: 1.35rem 1.5rem 2rem;
        }

        /* Cards & UI */
        .card {
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            background: #fff;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0.9rem 1.15rem;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
        }
        .stat-card {
            padding: 1rem 1.15rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            height: 100%;
        }
        .stat-label {
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 0.35rem;
        }
        .stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }
        .stat-sub {
            font-size: 0.76rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }
        .stat-icon {
            width: 38px; height: 38px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* Soft badges */
        .badge-soft-primary { background: #dbeafe; color: #1d4ed8; font-weight: 600; }
        .badge-soft-success { background: #d1fae5; color: #047857; font-weight: 600; }
        .badge-soft-warning { background: #fef3c7; color: #b45309; font-weight: 600; }
        .badge-soft-danger  { background: #fee2e2; color: #b91c1c; font-weight: 600; }
        .badge-soft-info    { background: #e0f2fe; color: #0369a1; font-weight: 600; }
        .badge-soft-secondary { background: #f1f5f9; color: #475569; font-weight: 600; }
        .badge { padding: 0.35em 0.65em; border-radius: 6px; font-size: 0.73rem; }

        /* Tables */
        .table { margin-bottom: 0; }
        .table > thead > tr > th {
            font-size: 0.73rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
            font-weight: 600;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 0.7rem 0.9rem;
            white-space: nowrap;
        }
        .table > tbody > tr > td {
            padding: 0.72rem 0.9rem;
            vertical-align: middle;
            border-color: #f1f5f9;
        }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }
        .form-control, .form-select { border-color: #cbd5e1; border-radius: 8px; font-size: 0.88rem; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.14); }
        .form-label { font-weight: 500; font-size: 0.83rem; color: #334155; margin-bottom: 0.35rem; }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1.25rem;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 2.2rem; opacity: 0.45; display: block; margin-bottom: 0.6rem; }

        .sb-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(15, 23, 42, 0.45);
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
                <div class="fw-bold text-truncate" style="font-size: 0.92rem; line-height: 1.2;">Marhaba Foods</div>
                <div class="text-truncate" style="font-size: 0.7rem; color: #94a3b8;">&amp; Catering System</div>
            </div>
        </a>

        <nav class="sb-nav">
            <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
            </a>

            <div class="sb-section">Operations</div>
            <a href="{{ route('customers.index') }}" class="sb-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Customers</span>
            </a>
            <a href="{{ route('events.index') }}" class="sb-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i><span>Catering Events</span>
            </a>
            <a href="{{ route('menu.index') }}" class="sb-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
                <i class="bi bi-journal-richtext"></i><span>Menu Management</span>
            </a>

            <div class="sb-section">Billing &amp; Khata</div>
            <a href="{{ route('quotations.index') }}" class="sb-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i><span>Quotations</span>
            </a>
            <a href="{{ route('invoices.index') }}" class="sb-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i><span>Invoices</span>
            </a>
            <a href="{{ route('payments.index') }}" class="sb-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i><span>Payments</span>
            </a>
            <a href="{{ route('reports.index') }}" class="sb-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i><span>Reports</span>
            </a>

            @if(auth()->user()->isAdmin())
                <div class="sb-section">Administration</div>
                <a href="{{ route('users.index') }}" class="sb-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i><span>User Management</span>
                </a>
                <a href="{{ route('settings.index') }}" class="sb-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i><span>Settings</span>
                </a>
            @endif
        </nav>

        <div class="sb-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sb-link text-danger-emphasis">
                    <i class="bi bi-box-arrow-left text-danger"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-light border d-lg-none" type="button" id="sbToggle" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="fw-semibold" style="font-size: 0.98rem;">@yield('page_title', 'Dashboard')</div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-sm-flex align-items-center gap-2 text-muted small">
                    <i class="bi bi-calendar3"></i>
                    <span>{{ now()->format('D, d M Y') }}</span>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 rounded-pill px-2 pe-3" data-bs-toggle="dropdown" type="button">
                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold" style="width:26px;height:26px;font-size:0.75rem;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="small fw-medium d-none d-md-inline">{{ auth()->user()->name }}</span>
                        <span class="badge {{ auth()->user()->isAdmin() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                            {{ auth()->user()->role?->name ?? 'User' }}
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                        <li class="px-3 py-2">
                            <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item small" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                            <li><a class="dropdown-item small" href="{{ route('users.index') }}"><i class="bi bi-people me-2"></i>User Management</a></li>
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
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm no-print" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm no-print" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Please fix the following issues:</div>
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
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;">
                        <i class="bi bi-trash3 fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Confirm Delete</h6>
                    <p class="text-muted small mb-3" id="confirmDeleteText">Are you sure you want to delete this record?</p>
                    <form method="POST" id="confirmDeleteForm">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-danger px-3">Delete</button>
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
