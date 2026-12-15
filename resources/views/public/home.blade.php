@extends('layouts.app')

@section('title', 'Beranda - Data Produk Toko')

@section('content')
<section class="hero py-5">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge text-bg-warning mb-3">Katalog Produk Toko</span>
                <h1 class="display-5 fw-bold mb-3">Temukan Produk Terbaik untuk Kebutuhan Anda</h1>
                <p class="lead mb-4 text-white-50">Halaman publik untuk menampilkan data produk secara informatif. Kelola data melalui dashboard admin setelah login.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="#katalog" class="btn btn-warning fw-semibold px-4">Lihat Katalog</a>
                    @auth
                        <a href="{{ route('produks.index') }}" class="btn btn-outline-light px-4">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light px-4">Login Admin</a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="text-muted small">Total Produk</div>
                            <div class="fs-2 fw-bold text-dark">{{ $totalProduk }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="text-muted small">Total Stok</div>
                            <div class="fs-2 fw-bold text-dark">{{ number_format($totalStok) }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="stat-card">
                            <div class="text-muted small mb-1">Kategori Tersedia</div>
                            <div class="fw-semibold text-dark">{{ $kategoris->count() ? $kategoris->join(', ') : 'Belum ada kategori' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="katalog">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Katalog Produk</h2>
                <p class="text-muted mb-0">Data produk ditampilkan langsung dari database.</p>
            </div>
            <form class="row g-2" method="GET" action="{{ route('home') }}">
                <div class="col-sm-5">
                    <input type="text" name="q" class="form-control" placeholder="Cari produk/kategori..." value="{{ request('q') }}">
                </div>
                <div class="col-sm-4">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3 d-grid">
                    <button class="btn btn-brand"><i class="bi bi-search me-1"></i>Filter</button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            @forelse($produks as $produk)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 overflow-hidden">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="product-img w-100" alt="{{ $produk->nama_produk }}">
                        @else
                            <div class="product-img d-flex align-items-center justify-content-center text-muted">
                                <div class="text-center">
                                    <i class="bi bi-image fs-1 d-block mb-1"></i>
                                    <small>Tidak ada gambar</small>
                                </div>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="card-title mb-0">{{ $produk->nama_produk }}</h5>
                                <span class="badge badge-kategori">{{ $produk->kategori }}</span>
                            </div>
                            <p class="fs-5 fw-bold text-success mb-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center small text-muted">
                                <span><i class="bi bi-box-seam me-1"></i>Stok: {{ $produk->stok }}</span>
                                <span>ID: #{{ $produk->id }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data produk.
                            @auth
                                <div class="mt-3"><a href="{{ route('produks.create') }}" class="btn btn-brand">Tambah Produk Pertama</a></div>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $produks->links() }}
        </div>
    </div>
</section>
@endsection
