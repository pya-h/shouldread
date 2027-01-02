<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ShouldReads' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-1: #6366f1;
            --brand-2: #8b5cf6;
            --brand-3: #d946ef;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #fdf4ff 50%, #f0f9ff 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: #1e293b;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(90deg, var(--brand-1), var(--brand-3));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
        }

        .app-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 1rem;
            box-shadow: 0 8px 30px rgba(99, 102, 241, 0.08);
        }

        .btn-gradient {
            background: linear-gradient(90deg, var(--brand-1), var(--brand-2));
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 0.6rem;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-gradient:hover,
        .btn-gradient:focus {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.35);
        }

        .page-title {
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(90deg, var(--brand-1), var(--brand-3));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .form-control,
        .form-select {
            border-radius: 0.6rem;
            border: 1px solid #e2e8f0;
            padding: 0.6rem 0.85rem;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand-1);
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.15);
        }

        .table {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }

        .table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            border-bottom-width: 1px;
            background: #f8fafc;
        }

        .table tbody tr {
            transition: background-color .15s ease;
        }

        .table tbody tr:hover {
            background-color: #f5f3ff;
        }

        .pill {
            display: inline-block;
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            color: #475569;
            background: #fff;
            border: 1px solid #e2e8f0;
            transition: all .15s ease;
        }

        .pill:hover {
            border-color: var(--brand-1);
            color: var(--brand-1);
            transform: translateY(-1px);
        }

        .pill.active {
            background: linear-gradient(90deg, var(--brand-1), var(--brand-2));
            border-color: transparent;
            color: #fff;
        }

        .field-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #334155;
        }

        footer {
            color: #94a3b8;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white/70 backdrop-blur border-bottom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('articles.index') }}">ShouldReads</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
                aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('articles.index') }}">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-gradient btn-sm ms-lg-2" href="{{ route('articles.create') }}">
                            <x-fas-plus class="me-1" style="width:.8rem;height:.8rem;" /> Add Article
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4 pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <x-fas-circle-check style="width:1.1rem;height:1.1rem;" />
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @elseif (session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <x-fas-triangle-exclamation style="width:1.1rem;height:1.1rem;" />
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="text-center py-4">
        &copy; {{ date('Y') }} ShouldReads
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
