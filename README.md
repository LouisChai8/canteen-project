# 🛒 SEMAT - Sistem Edukasi & Makanan Terpadu

SEMAT adalah aplikasi manajemen pemesanan makanan kantin berbasis web yang dirancang untuk mempermudah transaksi, pemantauan pesanan, dan rekapitulasi penjualan antara siswa dan penjual kantin secara efisien dan terorganisir.

---

## 📝 Deskripsi Aplikasi

Aplikasi **SEMAT** dibangun untuk mengatasi antrean dan ketidakteraturan pemesanan makanan di kantin sekolah. Dengan antarmuka yang responsif dan intuitif, penjual dapat memantau pesanan masuk secara real-time, melihat statistik pendapatan harian, serta mengelola status pesanan siswa (`pending`, `processing`, `completed`, `cancelled`) serta verifikasi kode pengambilan dalam satu panel kontrol dashboard yang terpusat.

---

## ✨ Fitur Utama

### Sisi Siswa / Pembeli
- **Katalog & Pencarian Menu:** Menjelajah menu makanan, minuman, dan cemilan lengkap dengan filter kategori, pencarian kata kunci, serta bagian menu terlaris (*best seller*).
- **Detail Item & Keranjang Interaktif:** Memilih jumlah (*quantity*), level pedas untuk menu tertentu, serta catatan khusus per item (*item note*) melalui *floating cart* berbasis AJAX.
- **Checkout & Kode Pengambilan:** Memilih waktu pengambilan (*pickup time*), menambahkan catatan pesanan (*order notes*), membuat transaksi secara atomik, dan mendapatkan `pickup_code` unik untuk diambil di kantin.
- **Pantauan Pesanan Aktif:** Melihat status pesanan aktif beserta kode pengambilan yang ditunjukkan ke penjaga kantin.

### Sisi Penjual / Admin
- **Dashboard Ringkasan Penjual:** Menampilkan total pesanan hari ini dan total pendapatan hari ini (di luar pesanan `cancelled`).
- **Visualisasi Penjualan (Chart Interaktif):** Grafik tren penjualan menggunakan Chart.js dengan filter rentang waktu **Hari Ini** (per 2 jam, 06:00–18:00), **7 Hari Terakhir**, dan **1 Bulan Terakhir**.
- **Tabel & Modal Detail Pesanan:** Memantau pesanan terbaru lengkap dengan kode ambil, nama siswa, rincian menu, catatan, status, dan total pembayaran.
- **Verifikasi Kode Ambil:** Memverifikasi `pickup_code` pesanan aktif dan menandai pesanan sebagai `completed` saat diserahkan ke siswa.

---

## 🛠️ Teknologi

- **Backend & Framework:** PHP & Laravel (MVC, Eloquent ORM, Middleware & Role Guard, `DB::transaction`)
- **Frontend & Styling:** Blade Templates, Tailwind CSS v4, Vite, dan Chart.js
- **Database:** MySQL (dengan skema migrasi relasional `users`, `menus`, `carts`, `orders`, `order_items`)

---

## 🏗️ Arsitektur Aplikasi

SEMAT menerapkan pola **MVC (Model–View–Controller)** di atas Laravel dengan pemisahan hak akses berbasis peran (`user` dan `admin`) melalui middleware autentikasi dan peran:

- **Routing (`routes/web.php`):** Mengatur alur tamu (`login`, `register`), pengguna terautentikasi (`catalog`, `cart`, `checkout`, `orders`), serta area penjual (`admin.dashboard`, verifikasi kode ambil).
- **Controllers (`app/Http/Controllers/`):**
  - `AuthController`: Mengelola *login*, *register*, *logout*, dan regenerasi sesi.
  - `CatalogController`: Menangani filter kategori, pencarian menu, *best seller*, dan ringkasan keranjang awal.
  - `CartController`: Menambah dan menghapus item keranjang serta mengembalikan *JSON cart summary*.
  - `OrderController`: Mengelola halaman *checkout*, pembuatan pesanan (`DB::transaction`, *pickup code* unik, pembersihan keranjang), daftar pesanan aktif siswa, dan verifikasi kode oleh admin.
  - `AdminController`: Menyiapkan metrik harian, data grafik multi-periode, dan daftar pesanan terbaru untuk dashboard penjual.
- **Models (`app/Models/`):** `User`, `Menu`, `Cart`, `Order`, dan `OrderItem` beserta relasi Eloquent, *query scope*, *accessor*, dan helper ringkasan keranjang.
- **Views (`resources/views/`):** Layout terpisah (`layouts.app` dan `layouts.admin`), *reusable partial* (`user.partials.menu-card`), halaman autentikasi, katalog, *checkout*, pesanan siswa, dan dashboard penjual.

---

## ⚙️ Instalasi

1. **Clone repositori**
   ```bash
   git clone https://github.com/LouisChai8/canteen-project.git
   cd canteen-project

   composer install
   npm install

   cp .env.example .env
   php artisan key:generate
   php artisan migrate

   npm run dev
   php artisan serve
   
## 🚀 Penggunaan
1. Registrasi / Masuk Akun: Buka aplikasi di browser, daftar akun baru (otomatis mendapat peran user) atau masuk menggunakan akun yang sudah terdaftar. Akun dengan peran admin akan diarahkan ke /admin/dashboard, sedangkan user ke /catalog.

2. Memilih Menu & Keranjang: Cari atau filter menu di Katalog, atur jumlah/level pedas/catatan item bila diperlukan, lalu tambahkan ke keranjang.

3. Checkout Pesanan: Buka halaman Pembayaran, pilih waktu pengambilan dan isi catatan pesanan (opsional), lalu kirim pesanan. Sistem akan mencatat pesanan dan menghasilkan Kode Ambil unik.

4. Pengambilan & Verifikasi oleh Penjual: Siswa menunjukkan kode ambil di menu Pesanan Saya. Penjual membuka Dashboard Penjual, memeriksa detail pesanan pada tabel/modal, dan memasukkan kode ambil pada form Verifikasi & Selesai untuk menyelesaikan transaksi.

## 🤝 Kontribusi
Proyek ini dikembangkan secara kolaboratif oleh Kelompok 4 (Louis Chai, Audrey Evelyn, Silvio Christian Lim, dan Yansen) untuk kebutuhan akademik/pembelajaran. Jika ingin berkontribusi atau melakukan perbaikan:

- Buat branch baru dari branch utama (git checkout -b fitur/nama-fitur).

- Lakukan perubahan kode secara terstruktur dan pastikan migrasi/alur fitur tetap berjalan baik.

- Commit perubahan dengan pesan yang jelas (git commit -m "Menambahkan ...").

- Push ke branch dan ajukan Pull Request untuk ditinjau bersama tim.

## 📄 Lisensi
Proyek SEMAT dibuat untuk keperluan akademik dan pembelajaran oleh Kelompok 4. Jika belum dicantumkan file lisensi khusus di repositori, penggunaan dan distribusi kode mengikuti ketentuan internal tim pengembang dan institusi terkait.