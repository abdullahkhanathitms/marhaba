<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sign In') — Marhaba Foods &amp; Catering</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(circle at top left, #d1fae5 0%, #f3f6f5 42%, #fef3c7 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
        }
        h5, h6 { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        .login-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border: 1px solid #dfe8e6;
            border-radius: 22px;
            box-shadow: 0 20px 45px rgba(11, 34, 32, 0.1);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #0b2220 0%, #0f3d39 100%);
            color: #fff;
            padding: 2rem 1.75rem 1.65rem;
            text-align: center;
            position: relative;
        }
        .login-logo {
            width: 54px; height: 54px;
            border-radius: 16px;
            background: linear-gradient(135deg, #14b8a6 0%, #0f766e 60%, #d97706 140%);
            display: inline-flex; align-items: center; justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.5rem; font-weight: 800; color: #fff;
            box-shadow: 0 6px 18px rgba(20, 184, 166, 0.35);
            margin-bottom: 0.75rem;
        }
        .form-control {
            border-radius: 11px;
            border-color: #cfd9d7;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 0.22rem rgba(15, 118, 110, 0.16);
        }
        .input-group-text {
            border-radius: 11px 0 0 11px;
            border-color: #cfd9d7;
            background: #f3f7f6;
            color: #0f766e;
        }
        .input-group .form-control { border-radius: 0 11px 11px 0; }
        .form-check-input:checked { background-color: #0f766e; border-color: #0f766e; }
        .btn-primary {
            background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
            border: 0;
            border-radius: 12px;
            padding: 0.72rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.28);
            transition: all 0.18s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #115e59 0%, #0f4e4a 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.35);
        }
    </style>
</head>
<body>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
