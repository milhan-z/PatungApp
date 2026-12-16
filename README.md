# PatungApp

Catat talangan, bagi adil, tagih tanpa sungkan.

PatungApp adalah aplikasi web untuk mencatat biaya bersama anak kos (listrik, wifi, galon, gas, kebersihan, belanja dapur). Setiap pengeluaran dibagi ke anggota kos, saldo tiap orang dihitung otomatis, lalu aplikasi menyarankan siapa transfer ke siapa dengan jumlah transfer paling sedikit.

Final Project mata kuliah Pemrograman Berbasis Kerangka Kerja (PBKK) kelas C, Teknik Informatika ITS, 2026. Tema poster: **SPLITBILL**.

| Nama | NRP |
|---|---|
| Muhammad Hilman Azhar | 5025241264 |
| A. Wildan Kevin Assyauqi | 5025241265 |

## Tautan

- Repositori: https://github.com/milhan-z/PatungApp
- Aplikasi online: menyusul setelah deployment
- Video demo dan deployment: menyusul

## Pemenuhan ketentuan

### Ketentuan umum

| Ketentuan | Implementasi |
|---|---|
| Framework CodeIgniter 4 / Laravel | Laravel 13 (PHP 8.3) |
| CRUD | Kos, anggota, pengeluaran, pembayaran, kategori, pengguna |
| Autentikasi login/logout | Laravel Breeze, pesan error berbahasa Indonesia, akun nonaktif tidak bisa masuk |
| Minimal 2 role | `admin` / `user` di tingkat aplikasi, `bendahara` / `anggota` di tiap kos |
| MySQL | MySQL/MariaDB lewat Eloquent dan migration |
| Generate laporan PDF | Laporan bulanan A4 dan kuitansi pembayaran A5 (dompdf) |
| Responsif desktop dan mobile | Sidebar di desktop, navigasi bawah di HP (lihat `docs/screenshots/37-tampilan-mobile.jpg`) |
| Aplikasi bisa dijalankan dan didemokan | Seeder data demo tiga bulan, akun demo di `DEMO.md` |

### Fitur wajib

| Fitur | Implementasi |
|---|---|
| Authentication | Login, register, lupa kata sandi, logout |
| CRUD minimal 2 modul | Pengeluaran, pembayaran, kos dan anggota, kategori (admin), pengguna (admin) |
| Multi role | Middleware `admin`, Policy untuk kos, pengeluaran, dan pembayaran |
| Laporan PDF | Menu Laporan per bulan, kuitansi untuk pembayaran yang sudah diterima |
| Dashboard statistik | Beranda kos (saldo, total bulan ini, grafik per kategori, grafik 6 bulan) dan ringkasan admin |
| Pencarian dan filter | Cari judul pengeluaran, filter pembayar, kategori, dan bulan; tab pembayaran; cari pengguna dan kos di admin |
| Responsif | Tailwind CSS, diuji di lebar 390px |
| Validasi input | Form Request dengan pesan Indonesia, termasuk cek total bagian harus sama dengan total pengeluaran |

### Fitur khusus SPLITBILL

| Fitur di poster | Implementasi |
|---|---|
| CRUD grup dan anggota | Buat kos, gabung pakai kode undangan 6 karakter, ubah info kos, jadikan bendahara, keluarkan anggota, keluar dari kos, hapus kos |
| CRUD transaksi pengeluaran | Tambah, lihat, ubah, hapus pengeluaran, lampiran nota, salin pengeluaran rutin dari bulan lalu |
| Pembagian tagihan otomatis | Bagi rata (sisa rupiah dibagikan supaya total pas) atau nominal tertentu per orang; saldo dan saran pelunasan dihitung otomatis |
| Laporan PDF rekap pengeluaran | Rekap per kategori, saldo, saran pelunasan, rincian pengeluaran dan pembayaran dalam satu bulan |

## Hak akses

| Aksi | Admin | Bendahara | Anggota |
|---|---|---|---|
| Kelola kategori dan pengguna, lihat semua kos | ya | - | - |
| Lihat beranda, pengeluaran, saldo, laporan kos | laporan saja | ya | ya |
| Tambah pengeluaran | - | ya | ya |
| Ubah/hapus pengeluaran | - | semua | yang dia catat |
| Catat pembayaran | - | ya | ya |
| Terima/tolak pembayaran | - | yang ditujukan ke dia | yang ditujukan ke dia |
| Ubah info kos, kelola anggota, hapus kos | - | ya | - |

Akses di luar hak ditolak dengan halaman 403 yang menjelaskan alasannya.

## Teknologi

- Laravel 13, PHP 8.3
- MySQL / MariaDB
- Laravel Breeze (Blade, Alpine.js, Tailwind CSS 3)
- barryvdh/laravel-dompdf untuk PDF
- Chart.js (CDN) untuk grafik
- PHPUnit untuk tes otomatis, GitHub Actions untuk menjalankan tes setiap push

## Struktur kode

```
app/
  Http/Controllers/     controller tipis (Kos, Anggota, Pengeluaran, Saldo, Pembayaran, Laporan, Admin/*)
  Http/Requests/        validasi input dan pesan error
  Http/Middleware/      EnsureUserIsAdmin, EnsureUserIsActive
  Models/               User, House, Expense, ExpenseShare, Settlement, Category, ActivityLog
  Policies/             HousePolicy, ExpensePolicy, SettlementPolicy
  Services/             BalanceService (saldo dan saran pelunasan), ExpenseService, ExpenseStats, MonthlyReport
database/migrations/    struktur tabel
database/seeders/       kategori dan data demo
resources/views/        Blade (halaman, komponen, PDF)
tests/                  89 tes fitur dan unit
```

## Basis data

```mermaid
erDiagram
    users ||--o{ house_members : ikut
    houses ||--o{ house_members : punya
    houses ||--o{ expenses : mencatat
    categories ||--o{ expenses : mengelompokkan
    users ||--o{ expenses : membayar
    expenses ||--o{ expense_shares : dibagi
    users ||--o{ expense_shares : menanggung
    houses ||--o{ settlements : punya
    users ||--o{ settlements : mengirim_menerima
    houses ||--o{ activity_logs : punya

    users {
        bigint id PK
        string name
        string email
        string phone
        enum role "admin, user"
        boolean is_active
    }
    houses {
        bigint id PK
        string name
        string address
        char invite_code "6 karakter, unik"
        string payment_info
        bigint created_by FK
    }
    house_members {
        bigint house_id FK
        bigint user_id FK
        enum role "bendahara, anggota"
        timestamp joined_at
    }
    categories {
        bigint id PK
        string name
        char color
    }
    expenses {
        bigint id PK
        bigint house_id FK
        bigint category_id FK
        bigint paid_by FK
        bigint created_by FK
        string title
        bigint amount "rupiah utuh"
        date expense_date
        enum split_type "equal, exact"
        string receipt_path
    }
    expense_shares {
        bigint expense_id FK
        bigint user_id FK
        bigint amount
    }
    settlements {
        bigint id PK
        bigint house_id FK
        bigint from_user_id FK
        bigint to_user_id FK
        bigint amount
        date paid_at
        string proof_path
        enum status "pending, confirmed, rejected"
    }
    activity_logs {
        bigint id PK
        bigint house_id FK
        bigint user_id FK
        string description
    }
```

Saldo tidak disimpan di tabel. `BalanceService` menghitungnya dari data yang ada:

```
saldo = total yang dia talangi - total bagiannya
        + pembayaran diterima yang dia kirim - pembayaran diterima yang dia terima
```

Saran pelunasan memakai cara greedy: anggota yang paling banyak berutang dipasangkan dengan anggota yang paling banyak menalangi, ditransfer sebesar nilai yang lebih kecil, lalu diulang sampai semua saldo nol.

## Menjalankan di lokal

Kebutuhan: PHP 8.3 atau lebih baru (ekstensi pdo_mysql, mbstring, gd, intl, zip, fileinfo), Composer, MySQL/MariaDB.

```bash
git clone https://github.com/milhan-z/PatungApp.git
cd PatungApp
composer install
cp .env.example .env        # isi DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://localhost:8000. Akun demo ada di [`DEMO.md`](DEMO.md).

Catatan untuk XAMPP: XAMPP 8.2 membawa PHP 8.2, sedangkan Laravel 13 butuh PHP 8.3. MySQL/MariaDB dari XAMPP tetap bisa dipakai; cukup jalankan `composer` dan `php artisan` memakai PHP 8.3 terpisah.

Aset CSS/JS sudah ada di `public/build`. `npm install` dan `npm run build` hanya perlu kalau mengubah tampilan.

## Pengujian

### Tes otomatis

```bash
php artisan test
```

Hasil terakhir: 89 tes lulus, 234 assertion. Tes memakai SQLite in-memory sehingga tidak menyentuh database lokal.

| File | Jumlah | Yang diuji |
|---|---|---|
| `Unit/BalanceMathTest` | 4 | Bagi rata dengan sisa rupiah, saran pelunasan greedy |
| `Feature/BalanceServiceTest` | 5 | Saldo kos 4 orang; pembayaran menunggu/ditolak tidak mengubah saldo |
| `Feature/ExpenseTest` | 12 | CRUD pengeluaran, validasi total bagian dan tanggal, cari dan filter, salin bulan lalu, pengeluaran mantan anggota dikunci |
| `Feature/SettlementTest` | 6 | Catat pembayaran dengan bukti, hanya penerima yang menjawab, batal selama menunggu |
| `Feature/HouseTest` | 15 | Buat, gabung, pengaturan, keluarkan anggota, hapus kos |
| `Feature/AccessTest` | 8 | 403 untuk non-anggota dan non-admin, tamu diarahkan ke login, akun nonaktif, arah login sesuai role |
| `Feature/AdminTest` | 9 | Kategori, nonaktifkan pengguna, daftar kos |
| `Feature/ReportTest` | 5 | PDF laporan bulanan, kuitansi hanya untuk pembayaran diterima, hak unduh laporan |
| `Feature/PageTest` | 4 | Halaman utama, halaman login dan pesan error berbahasa Indonesia |
| `Feature/Auth/*`, `ProfileTest` | 21 | Login, register, reset kata sandi, profil |

### Uji manual di browser

Diuji di Chrome dengan database MariaDB berisi data seeder. Semua gambar ada di `docs/screenshots`.

| No | Skenario | Hasil |
|---|---|---|
| 1 | Login dengan kata sandi salah | Muncul "Email atau kata sandi salah." |
| 2 | Login bendahara | Masuk ke beranda kos dengan saldo dan grafik |
| 3 | Cari "galon" + filter pembayar Wildan | Satu baris sesuai |
| 4 | Simpan form pengeluaran kosong dengan tanggal besok | Pesan wajib isi dan "Tanggal tidak boleh melewati hari ini." |
| 5 | Nominal tertentu, bagian kurang dari total | Tombol simpan nonaktif, muncul sisa yang belum dibagi |
| 6 | Form yang sama dipaksa terkirim ke server | Ditolak: total bagian harus sama dengan total pengeluaran |
| 7 | Tambah, lihat, ubah, hapus pengeluaran | Berhasil, saldo dihitung ulang |
| 8 | Terima dan tolak pembayaran | Status berubah, saldo hanya berubah saat diterima |
| 9 | Anggota mencatat pembayaran dengan bukti transfer | Status "Menunggu", bukti bisa dilihat |
| 10 | Anggota membuka URL edit pengeluaran orang lain | 403 |
| 11 | Pengguna membuka kos yang bukan miliknya / `/admin` | 403 |
| 12 | Hapus kos yang saldonya belum nol | Ditolak dengan alasan |
| 13 | Hapus kos yang sudah lunas | Kos dan datanya terhapus |
| 14 | Gabung kos dengan kode undangan | Masuk ke kos tujuan |
| 15 | Admin menghapus kategori yang dipakai | Ditolak |
| 16 | Admin menonaktifkan pengguna, lalu pengguna itu login | "Akun ini dinonaktifkan admin." |
| 17 | Tampilan lebar 390px | Navigasi bawah, kartu menyesuaikan layar |
| 18 | Unduh laporan PDF dan kuitansi | Contoh hasilnya ada di `docs/contoh-pdf` |

## Tampilan

| Beranda bendahara | Pengeluaran |
|---|---|
| ![Beranda](docs/screenshots/03-beranda-bendahara.jpg) | ![Pengeluaran](docs/screenshots/05-pengeluaran-daftar.jpg) |
| **Saldo dan saran pelunasan** | **Pembayaran** |
| ![Saldo](docs/screenshots/16-saldo-saran-pelunasan.jpg) | ![Pembayaran](docs/screenshots/17-pembayaran-daftar.jpg) |
| **Laporan bulanan** | **Ringkasan admin** |
| ![Laporan](docs/screenshots/19-laporan-bulanan.jpg) | ![Admin](docs/screenshots/29-admin-ringkasan.jpg) |

Tampilan HP:

![Mobile](docs/screenshots/37-tampilan-mobile.jpg)

## Deployment

Menyusul. Bagian ini akan berisi langkah deployment dan tautan aplikasi online.
