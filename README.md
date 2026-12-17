# PatungApp

Catat talangan, bagi adil, tagih tanpa sungkan.

PatungApp adalah aplikasi web untuk mencatat biaya bersama anak kos (listrik, wifi, galon, gas, kebersihan, belanja dapur). Setiap pengeluaran dibagi ke anggota kos, saldo tiap orang dihitung otomatis, lalu aplikasi menyarankan siapa transfer ke siapa supaya semua saldo kembali nol.

Final Project mata kuliah Pemrograman Berbasis Kerangka Kerja (PBKK) kelas C, Teknik Informatika ITS, 2026. Tema poster: **SPLITBILL**.

| Nama | NRP |
|---|---|
| Muhammad Hilman Azhar | 5025241264 |
| A. Wildan Kevin Assyauqi | 5025241265 |

## Tautan

- Repositori: https://github.com/milhan-z/PatungApp
- Aplikasi online: https://patungapp-production.up.railway.app/
- Video demo dan deployment: https://youtu.be/vB9onzucjN0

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

## Desain antarmuka

Pengguna sasaran: penghuni kos dan kontrakan (18 sampai 25 tahun) yang membuka aplikasi dari HP, kebanyakan masuk karena diundang bendahara. Tampilannya akrab dan tidak kaku, tetapi tetap tenang karena isinya soal uang.

- **Beranda** dibuka dengan sapaan "Hai, {nama}" dan kartu saldo hijau tua beserta tombol bayar atau ingatkan lewat WhatsApp. Ringkasan bulan tampil dalam satu kartu tiga kolom.
- **Bentuk lembut tanpa hiasan**: kartu bersudut 16 px dengan garis tepi tipis, tombol berbentuk pil. Tidak ada gradasi, efek kaca buram, atau animasi hiasan.
- **Avatar dan ikon kategori**: tiap anggota punya avatar inisial berwarna tetap, tiap kategori punya ikon garis dari set Heroicons yang sama dengan menu (`Category::icon()`) dan titik warna kategorinya.
- **Warna** diambil dari logo: hijau tua `#1F3A32` dan aksen emas `#D19A35`. Saldo memakai `#0F7A6C` (positif) dan `#C2410C` (negatif), lolos kontras WCAG 4,5:1 dan tetap bisa dibedakan oleh penderita buta warna merah-hijau (`docs/desain/cek_warna.py`, `docs/desain/palet-warna.png`).
- **Tidak hanya warna**: saldo punya tanda +/− dan label ("akan menerima", "perlu bayar", "lunas"), badge status punya ikon jam, centang, atau silang.
- **Teks** memakai "kamu", kalimat pendek, dan tombol berupa kata kerja ("Catat pengeluaran", "Kirim untuk dikonfirmasi").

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
tests/                  95 tes fitur dan unit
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

Hasil terakhir: 95 tes lulus, 262 assertion. Tes memakai SQLite in-memory sehingga tidak menyentuh database lokal.

| File | Jumlah | Yang diuji |
|---|---|---|
| `Unit/BalanceMathTest` | 4 | Bagi rata dengan sisa rupiah, saran pelunasan greedy |
| `Feature/BalanceServiceTest` | 5 | Saldo kos 4 orang; pembayaran menunggu/ditolak tidak mengubah saldo |
| `Feature/ExpenseTest` | 12 | CRUD pengeluaran, validasi total bagian dan tanggal, cari dan filter, salin bulan lalu, pengeluaran mantan anggota dikunci |
| `Feature/SettlementTest` | 6 | Catat pembayaran dengan bukti, hanya penerima yang menjawab, batal selama menunggu |
| `Feature/HouseTest` | 18 | Buat, gabung, satu akun satu kos, langsung ke beranda, pengaturan, keluarkan anggota, hapus kos |
| `Feature/AccessTest` | 8 | 403 untuk non-anggota dan non-admin, tamu diarahkan ke login, akun nonaktif, arah login sesuai role |
| `Feature/AdminTest` | 11 | Kategori, nonaktifkan pengguna, daftar kos, admin tidak bisa membuat atau gabung kos |
| `Feature/ReportTest` | 6 | PDF laporan bulanan, baris per anggota bisa dijumlah, kuitansi hanya untuk pembayaran diterima, hak unduh laporan |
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

Aplikasi online: **https://patungapp-production.up.railway.app** (akun demo sama dengan [`DEMO.md`](DEMO.md)).

### Railway (yang dipakai sekarang)

Satu proyek Railway berisi dua service:

- **PatungApp**: dibangun dari `Dockerfile` repo ini, domain publik diarahkan ke port `7860`, dan volume dipasang di `/var/www/html/storage/app/public` supaya foto nota dan bukti transfer tidak hilang saat redeploy.
- **MySQL**: template MySQL bawaan Railway. Aplikasi tersambung lewat jaringan internal dengan variabel referensi `DB_HOST=${{MySQL.MYSQLHOST}}`, `DB_PORT=${{MySQL.MYSQLPORT}}`, `DB_DATABASE=${{MySQL.MYSQLDATABASE}}`, `DB_USERNAME=${{MySQL.MYSQLUSER}}`, dan `DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}`.

Variabel lain di service PatungApp sama dengan daftar Hugging Face di bawah (tanpa `MYSQL_ATTR_SSL_CA`), ditambah `PORT=7860` dan `RAILWAY_RUN_UID=0` supaya container bisa menulis ke volume. Migrasi dan data demo dijalankan otomatis oleh `docker/entrypoint.sh` saat container start.

### Alternatif gratis tanpa kartu kredit

Proyek ini juga sudah disiapkan untuk deployment gratis **tanpa kartu kredit** menggunakan **Hugging Face Spaces (Docker)** dan **TiDB Cloud Starter (MySQL)** (serta mendukung **Render** via `render.yaml`).

### 1. Siapkan database di TiDB Cloud Starter

1. Buat akun di [TiDB Cloud](https://tidbcloud.com/) dan buat cluster **Starter (Free Tier)**.
2. Buat database (misalnya `patungapp`) dan catat kredensial koneksi MySQL dari menu **Connect**: `DB_HOST`, `DB_PORT` (`4000`), `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

### 2. Deploy aplikasi ke Hugging Face Spaces (Docker, Tanpa Kartu Kredit)

1. Buat Space baru di [Hugging Face Spaces](https://huggingface.co/new-space) dengan SDK **Docker** (template **Blank**), hardware **CPU basic (Free)**, dan visibility **Public**.
2. Di **Settings → Variables and secrets**, tambahkan:
   - **Secrets:** `APP_KEY` (buat dengan `php artisan key:generate --show`), `DB_USERNAME`, `DB_PASSWORD`.
   - **Variables:** `APP_NAME=PatungApp`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=en`, `APP_FAKER_LOCALE=id_ID`, `APP_URL=https://<username>-<space>.hf.space`, `LOG_CHANNEL=stderr`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=4000`, `DB_DATABASE=patungapp`, `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, `FILESYSTEM_DISK=public`, `RUN_MIGRATIONS=true`, `RUN_DEMO_SEED=true`.
3. Push kode ke repo Space (tambahkan YAML frontmatter `sdk: docker` dan `app_port: 7860` di bagian atas `README.md` pada branch yang di-push ke Hugging Face Spaces).
4. Saat container mulai berjalan, [`docker/entrypoint.sh`](docker/entrypoint.sh) otomatis menjalankan `migrate --force` dan `db:seed --force` (hanya jika tabel `users` masih kosong) sebelum menyalakan Apache di port `7860`.

*(Alternatif: file [`render.yaml`](render.yaml) juga tetap tersedia jika ingin deploy ke Render Web Service Docker.)*

### 3. Aktifkan Cron Job Keep-Alive

Agar Space gratis tidak tertidur saat tidak ada trafik, sudah tersedia workflow [`.github/workflows/keep-alive.yml`](.github/workflows/keep-alive.yml) yang memanggil endpoint `/up` setiap 10 menit:

1. Buka repo GitHub → **Settings** → **Secrets and variables** → **Actions** → tab **Variables**.
2. Tambahkan repository variable baru bernama `APP_URL` dengan nilai URL aplikasi kamu (contoh: `https://<username>-patungapp.hf.space`).

> **Catatan jadwal:** Jadwal cron di GitHub Actions bisa mengalami delay saat trafik antrean GitHub sedang ramai. Jika butuh interval yang lebih presisi tanpa delay, kamu bisa memakai layanan gratis seperti [cron-job.org](https://cron-job.org/) untuk melakukan HTTP `GET` ke `https://<domain-anda>/up` setiap 10 menit.

### Catatan penyimpanan file (Container Ephemeral Disk)

Disk container pada paket gratis bersifat *ephemeral*: file upload di `storage/app/public` (lampiran nota pengeluaran dan bukti transfer) akan terhapus ketika container restart atau rebuild. Data di database TiDB tetap tersimpan permanen.
