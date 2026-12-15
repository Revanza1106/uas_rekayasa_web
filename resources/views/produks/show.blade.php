@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h2 class="fw-bold mb-1">Detail Produk</h2>
                    <p class="text-muted mb-0">Informasi lengkap produk #{{ $produk->id }}.</p>
                </div>
                <a href="{{ route('produks.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-3">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-fluid rounded" alt="{{ $produk->nama_produk }}" style="max-height: 340px; object-fit: cover;">
                        @else
                            <div class="text-muted text-center py-5">
                                <i class="bi bi-image fs-1 d-block mb-2"></i>
                                Tidak ada gambar
                            </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4">
                            <span class="badge badge-kategori mb-2">{{ $produk->kategori }}</span>
                            <h3 class="fw-bold">{{ $produk->nama_produk }}</h3>
                            <p class="fs-4 fw-bold text-success mb-4">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                            <table class="table table-sm">
                                <tr><th style="width:140px;">ID Produk</th><td>#{{ $produk->id }}</td></tr>
                                <tr><th>Kategori</th><td>{{ $produk->kategori }}</td></tr>
                                <tr><th>Harga</th><td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td></tr>
                                <tr><th>Stok</th><td>{{ $produk->stok }}</td></tr>
                                <tr><th>Dibuat</th><td>{{ $produk->created_at->format('d M Y H:i') }}</td></tr>
                                <tr><th>Diperbarui</th><td>{{ $produk->updated_at->format('d M Y H:i') }}</td></tr>
                            </table>
                            <div class="d-flex gap-2 mt-4">
                                <a href="{{ route('produks.edit', $produk) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
                                <form action="{{ route('produks.destroy', $produk) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
