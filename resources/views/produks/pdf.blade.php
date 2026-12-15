<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { margin: 0 0 4px 0; }
        .meta { margin-bottom: 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 8px; vertical-align: top; }
        th { background: #f0f0f0; text-align: left; }
        .text-right { text-align: right; }
        .footer { margin-top: 16px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h2>Laporan Data Produk Toko</h2>
    <div class="meta">
        Dicetak: {{ now()->format('d M Y H:i') }}<br>
        Aplikasi: CRUD UAS Rekayasa Web (NIM 251011700402)
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th style="width: 60px;">ID</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th style="width: 110px;">Harga</th>
                <th style="width: 60px;">Stok</th>
                <th style="width: 120px;">Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produks as $i => $produk)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>#{{ $produk->id }}</td>
                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->kategori }}</td>
                    <td class="text-right">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $produk->stok }}</td>
                    <td>{{ $produk->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total produk: {{ $produks->count() }} | Total stok: {{ $produks->sum('stok') }}
    </div>
</body>
</html>
