@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h2 class="fw-bold mb-1">Edit Produk</h2>
                    <p class="text-muted mb-0">Perbarui data produk #{{ $produk->id }}.</p>
                </div>
                <a href="{{ route('produks.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <div class="fw-semibold mb-1">Periksa input berikut:</div>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('produks.update', $produk) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $produk->kategori) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga" class="form-control" value="{{ old('harga', $produk->harga) }}" min="0" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stok" class="form-control" value="{{ old('stok', $produk->stok) }}" min="0" step="1" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Gambar Produk</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
                                <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                                <div class="mt-3 d-flex gap-3 align-items-start flex-wrap">
                                    @if($produk->gambar)
                                        <div>
                                            <div class="small text-muted mb-1">Gambar saat ini:</div>
                                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="rounded border" style="max-height: 180px;" alt="Gambar saat ini">
                                        </div>
                                    @endif
                                    <div>
                                        <div class="small text-muted mb-1">Preview baru:</div>
                                        <img id="preview" class="rounded border {{ $produk->gambar ? 'd-none' : 'd-none' }}" style="max-height: 180px;" alt="Preview">
                                        <div id="previewPlaceholder" class="text-muted small">Belum ada gambar baru dipilih.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-brand px-4"><i class="bi bi-save me-1"></i>Update</button>
                            <a href="{{ route('produks.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');
    const placeholder = document.getElementById('previewPlaceholder');
    if (!file) { preview.classList.add('d-none'); preview.src = ''; placeholder.classList.remove('d-none'); return; }
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
    placeholder.classList.add('d-none');
}
</script>
@endpush
