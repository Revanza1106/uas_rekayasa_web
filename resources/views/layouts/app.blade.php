<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Produk')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #0f766e;
            --brand-dark: #134e4a;
            --accent: #f59e0b;
            --bg-soft: #f6fbfa;
        }
        body { background: #f8fafc; color: #1f2937; }
        .navbar-brand { font-weight: 700; letter-spacing: .3px; }
        .bg-brand { background: linear-gradient(120deg, var(--brand-dark), var(--brand)); }
        .btn-brand { background: var(--brand); color: #fff; border: none; }
        .btn-brand:hover { background: var(--brand-dark); color: #fff; }
        .card { border: 0; box-shadow: 0 8px 24px rgba(15, 23, 42, .06); }
        .hero {
            background: linear-gradient(120deg, rgba(19,78,74,.95), rgba(15,118,110,.88)),
                        radial-gradient(circle at top right, #f59e0b55, transparent 40%);
            color: #fff;
        }
        .stat-card { background: #fff; border-radius: 14px; padding: 1rem 1.25rem; box-shadow: 0 8px 24px rgba(15,23,42,.06); }
        .product-img { height: 220px; object-fit: cover; background: #e5e7eb; }
        .thumb { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; background: #e5e7eb; }
        .badge-kategori { background: #ecfeff; color: #0f766e; border: 1px solid #99f6e4; }
        footer { color: #6b7280; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-brand shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-bag-check-fill me-2"></i>Toko Produk UAS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('produks.index') }}">Kelola Produk</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-light ms-lg-2">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-sm btn-warning ms-lg-2 fw-semibold" href="{{ route('login') }}">Login Admin</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="py-4 mt-5 border-top bg-white">
    <div class="container small d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} Aplikasi CRUD Produk - UAS Rekayasa Web</span>
        <span>NIM: 251011700402 | Kategori: Data Produk Toko</span>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
