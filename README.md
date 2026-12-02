# PT. Tri Tunggal Perdana — Web Platform

Monorepo website resmi **PT. Tri Tunggal Perdana** yang terdiri dari dua aplikasi Laravel yang saling tersinkronisasi melalui satu database (`ecomerce_db`) dan shared storage gambar produk:

- **`ttp-customer/`** (Laravel 11, PHP 8.2+) — Website publik customer: Home, Katalog Produk & Spare Part, Detail Produk, Keranjang & Checkout (validasi & pengurangan stok otomatis), 4 Halaman Layanan (*Rental Alat Berat, Perbaikan & Servis, Jasa Kontraktor, Transportasi*), About, Contact, dan Floating WhatsApp dinamis.
- **`ttp-admin/`** (Laravel 10, PHP 8.2+) — Panel Admin: Dashboard & Grafik 6 Bulan, CRUD Produk/Kategori/Diskon, Manajemen Orders & Pengiriman (plus badge notifikasi order Pending & hapus order), Monitor Keranjang Aktif, Manajemen Layanan & Kontraktor, Pengaturan Nomor WhatsApp Aktif, dan Manajemen Akun Admin (*khusus Super Admin*).
- **`docs/`** — Buku panduan penggunaan PDF terpisah untuk Admin dan Customer.

## Setup Lokal Singkat
1. Salin `.env.example` (atau `.env.production.example` untuk server) menjadi `.env` di masing-masing folder (`ttp-customer/` dan `ttp-admin/`).
2. Jalankan `composer install` di masing-masing folder.
3. Import database `ecomerce_db` dan arahkan `SHARED_STORAGE_PATH` serta symlink `ttp-admin/public/storage` ke `ttp-customer/public/storage`.
4. Jalankan:
   - Customer: `php artisan serve --port=8000`
   - Admin: `php artisan serve --port=8001`
