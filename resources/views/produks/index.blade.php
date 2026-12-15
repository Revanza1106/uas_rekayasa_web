@extends('layouts.app')

@section('title', 'Kelola Data Produk')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Kelola Data Produk</h2>
            <p class="text-muted mb-0">CRUD data produk toko (kategori NIM terakhir: 2).</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('produks.export.pdf') }}" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </a>
            <a href="{{ route('produks.create') }}" class="btn btn-brand">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="produkTable" class="table table-hover align-middle" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produks as $index => $produk)
                            <tr>
                                <td>{{ $produks->firstItem() + $index }}</td>
                                <td>
                                    @if($produk->gambar)
                                        <img src="{{ asset('storage/' . $produk->gambar) }}" class="thumb" alt="{{ $produk->nama_produk }}">
                                    @else
                                        <div class="thumb d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image"></i></div>
                                    @endif
                                </td>
                                <td>#{{ $produk->id }}</td>
                                <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                                <td><span class="badge badge-kategori">{{ $produk->kategori }}</span></td>
                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>{{ $produk->stok }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('produks.show', $produk) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('produks.edit', $produk) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('produks.destroy', $produk) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $produks->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#produkTable').DataTable({
            paging: false,
            info: false,
            searching: true,
            ordering: true,
            order: [[2, 'desc']],
            columnDefs: [
                { orderable: false, targets: [0, 1, 7] }
            ],
            language: {
                search: 'Cari:',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data produk'
            }
        });
    });
</script>
@endpush
