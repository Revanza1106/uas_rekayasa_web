# CRUD UAS - Data Produk Toko

- Nama Project: `crud_uas_251011700402`
- Database: `db_uas_251011700402`
- NIM: `251011700402` (digit terakhir 2 = Data Produk Toko)
- Stack: Laravel 12, Bootstrap 5, MySQL/MariaDB, DomPDF

## Fitur
- Halaman publik katalog produk (tanpa login)
- Login admin (username/password)
- CRUD Data Produk (ID, Gambar, Nama Produk, Kategori, Harga, Stok)
- Validasi input
- Export PDF laporan produk
- DataTables pada halaman admin

## Login Default
- Username: `admin`
- Password: `admin123`

## Jalankan dengan Docker (1 container)
Dari folder project:

```bash
docker compose up --build
```

Lalu buka: http://localhost:8080

## Catatan Docker
Satu container menjalankan Nginx + PHP-FPM + MariaDB (supervisord), sesuai kebutuhan UAS.
