<h1 align="center">Lokalwear</h1>

<p align="center"><em>Sistem Inventori &amp; Pemesanan Toko Fashion</em></p>

<p align="center">
<img src="https://img.shields.io/badge/Laravel-12-red" alt="Laravel 12">
<img src="https://img.shields.io/badge/PHP-8.2-777BB4" alt="PHP 8.2">
<img src="https://img.shields.io/badge/TailwindCSS-3-38BDF8" alt="Tailwind CSS 3">
<img src="https://img.shields.io/badge/MySQL-8.4-4479A1" alt="MySQL 8.4">
</p>

---

**Lokalwear** adalah aplikasi web untuk toko pakaian streetwear lokal: **admin** mengelola stok, kategori, supplier, dan memproses pesanan; **pelanggan** berbelanja dari katalog, memesan dengan pilihan ukuran, membayar via transfer, dan melacak status pesanannya.

Dibangun sebagai **Project Akhir mata kuliah Pemrograman Framework (Laravel)** — Politeknik Elektronika Negeri Surabaya.

## Fitur

**Sisi Pelanggan**
- Landing page publik dengan koleksi live dari database
- Katalog dengan **pemilihan ukuran (S/M/L/XL) dan stok per ukuran**
- Keranjang belanja & checkout (nama, HP, email, alamat pengiriman)
- Pembayaran transfer dengan instruksi rekening otomatis
- **"Pesanan Saya"**: riwayat + detail pesanan, timeline status (Pending → Disiapkan → Dikirim → Selesai), status pembayaran
- Invoice siap cetak / simpan PDF

**Sisi Admin**
- Dashboard: KPI, grafik penjualan 7 hari, pesanan terbaru, peringatan stok per varian
- CRUD produk, kategori, dan supplier (master data)
- POS: buat pesanan atas nama pelanggan walk-in
- **Restock per ukuran** + tambah ukuran baru (dari supplier terkait)
- Proses pesanan: ubah status bertahap (tidak bisa lompat), konfirmasi pembayaran transfer
- Batalkan pesanan — stok semua varian otomatis kembali ke gudang
- Export daftar pesanan ke CSV

## Skema Database (7 tabel bisnis)

![Diagram relasi tujuh tabel bisnis Lokalwear](docs/diagram/relasi-data.svg)

[Buka sumber diagram HTML](docs/diagram/relasi-data.html). Garis solid menunjukkan relasi yang dijaga database; garis putus-putus menunjukkan referensi yang dipakai aplikasi tanpa *foreign key* (kunci penghubung antar tabel).

| Tabel | Isi |
|---|---|
| `users` | Akun admin & pelanggan (kolom `type`) |
| `categories` | Jenis produk (Kaos, Knitwear, Jaket, Celana, Aksesoris) |
| `suppliers` | Pemasok / sumber restock tiap produk |
| `products` | Data produk: nama, harga, foto, deskripsi |
| `product_sizes` | **Varian ukuran — stok disimpan per ukuran** |
| `orders` | Kepala pesanan: pelanggan, alamat, total, status, pembayaran |
| `order_items` | Detail pesanan: varian ukuran apa, jumlah, harga, subtotal |

## Transaksi Database (Inti Sistem)

Dua proses bisnis berjalan dalam `DB::transaction` — satu aksi menulis ke beberapa tabel DAN mengubah stok, dijamin atomik (semua jadi atau semua batal):

1. **Place order** (`ManagesCart::place_order`) — sekali checkout: INSERT `orders` + INSERT `order_items` + UPDATE stok `product_sizes` (berkurang). Stok kurang di tengah proses → exception → seluruh penulisan di-rollback.
2. **Cancel order** (`AdminController::cancel_order`) — batalkan pesanan: UPDATE stok semua varian (kembali) + UPDATE `orders.status = 'dibatalkan'`.

## Instalasi

```bash
git clone https://github.com/ArdineSB/inventory-management-system.git
cd inventory-management-system

composer install
npm install && npm run build

cp .env.example .env      # atur DB_DATABASE=inventory + kredensial MySQL
php artisan migrate       # membangun semua tabel

php artisan serve         # buka http://localhost:8000
```

Seed data demo (opsional — jangan `migrate:fresh` di database yang sudah terisi):

```bash
mysql -u root inventory < database/seed-fashion.sql
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | `testadmin@gmail.com` | `2468` |
| Pelanggan | `testuser@gmail.com` | `2468` |

## Tech Stack

Laravel 12 (PHP 8.2) · Blade · Eloquent ORM · MySQL 8.4 · Tailwind CSS 3 · Alpine.js · Vite · Auth: Laravel Breeze (dimodifikasi — role admin/user + middleware)

> Grafik dashboard, keranjang, export CSV, dan invoice PDF semuanya tanpa library tambahan — implementasi native (CSS murni, session, `fputcsv`, `window.print`).

## Struktur Ringkas

```
app/Http/Controllers/           AdminController, UserController, ProfileController
app/Http/Controllers/Concerns/ ManagesCart (logika keranjang & transaksi checkout)
app/Models/                    Products, ProductSize, Category, Supplier, Order, OrderItem
database/migrations/           Skema + evolusi (varian ukuran, alamat, pembayaran)
database/seed-fashion.sql      Data demo streetwear
resources/views/               admin/ · user/ · layout/ · components/ · landing page
public/db_image/               Foto produk
```

---

<p align="center">Project Akhir — Pemrograman Framework · PENS</p>
