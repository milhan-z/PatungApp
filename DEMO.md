# Catatan demo PatungApp

## Persiapan (sebelum asisten datang)

Butuh PHP 8.3 (Laravel 13 tidak jalan di PHP 8.2 bawaan XAMPP 8.2). MariaDB dari XAMPP tetap bisa dipakai.

```bash
# pastikan MySQL/MariaDB jalan dan .env sudah benar
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Aset CSS/JS sudah ada di `public/build`, jadi tidak perlu `npm`. Grafik memakai Chart.js dari CDN jsdelivr, jadi laptop demo perlu internet. Tanpa internet halaman tetap jalan; hanya grafiknya yang tidak tampil.

Seeder memakai tanggal tetap (Oktober sampai 16 Desember 2026), jadi data selalu sama setiap kali di-seed ulang.

Buka dua jendela browser: satu normal, satu incognito, supaya bisa login dua akun sekaligus.

## Akun demo

Semua kata sandi: `password`

| Email | Peran | Kos |
|---|---|---|
| admin@patungapp.test | admin aplikasi | tidak ikut kos |
| hilman@patungapp.test | bendahara | Kontrakan Keputih Gg. 2 |
| wildan@patungapp.test | anggota | Keputih Gg. 2 |
| dimas@patungapp.test | anggota | Keputih Gg. 2 |
| raka@patungapp.test | anggota | Keputih Gg. 2 |
| sari@patungapp.test | anggota | Keputih Gg. 2 |
| bima@patungapp.test | bendahara | Kos Mulyosari Blok C |
| nadia@patungapp.test | anggota | Kos Mulyosari Blok C |
| fajar@patungapp.test | anggota | Kos Mulyosari Blok C |

Kode undangan: Keputih Gg. 2 = `KPT2AB` (id 1), Mulyosari Blok C = `MLY7CQ` (id 2).

Kondisi awal Keputih Gg. 2 (Desember 2026):
- Saldo: Hilman +395.000, Raka +88.000, Wildan -204.000, Dimas -147.000, Sari -132.000.
- Saran pelunasan: Wildan ke Hilman 204.000, Dimas ke Hilman 147.000, Sari ke Raka 88.000, Sari ke Hilman 44.000.
- Dua pembayaran menunggu konfirmasi: Dimas ke Hilman 147.000, Sari ke Raka 88.000.

## Urutan demo (sekitar 10 menit)

Nomor dalam kurung merujuk ke ketentuan dosen.

1. **Landing dan login (3).** Buka `/`, klik Masuk, login sebagai Hilman. Coba juga salah kata sandi: muncul "Email atau kata sandi salah." (10).
2. **Dashboard statistik (8).** Beranda Keputih Gg. 2: kartu saldo pribadi (dominan), ringkasan bulan, grafik per kategori, grafik 6 bulan, pembayaran yang menunggu konfirmasi, aktivitas terbaru. Ganti bulan pakai pemilih bulan.
3. **CRUD Pengeluaran (2, 10).** Menu Pengeluaran, klik tombol +.
   - Bagi rata: "Galon", Rp20.000, semua anggota. Tunjukkan bagian per orang Rp4.000.
   - Nominal tertentu: total Rp300.000, isi bagian sampai kurang. Tombol simpan nonaktif dan muncul "Sisa ... belum dibagi". Kalau dipaksa lewat server, validasi menolak dengan "Total bagian ... harus sama dengan total pengeluaran ...".
   - Buka detail, edit, lalu hapus (ada dialog konfirmasi).
   - "Salin dari bulan lalu" untuk pengeluaran rutin (wifi, listrik).
4. **Pencarian dan filter (9).** Di Pengeluaran: cari judul ("galon"), filter siapa yang membayar, chip kategori, pindah bulan. Di Pembayaran: tab Masuk/Keluar/Semua. Di admin: cari pengguna dan kos.
5. **Saldo dan saran pelunasan.** Menu Saldo: tanda + berarti dia akan menerima, tanda − berarti dia masih perlu bayar (ada labelnya juga, tidak hanya warna). Saldo dihitung dari semua bulan. Saran pelunasan memakai algoritma greedy (yang paling berutang membayar ke yang paling banyak menalangi), jadi untuk n anggota yang saldonya belum nol, transfernya paling banyak n - 1.
6. **CRUD Pembayaran dan konfirmasi (2).**
   - Di jendela incognito login sebagai Wildan, Catat pembayaran ke Hilman Rp204.000 (bisa lampirkan bukti transfer).
   - Kembali ke Hilman: menu Pembayaran punya badge jumlah yang menunggu, dan Beranda menampilkan "Menunggu konfirmasimu". Klik Terima. Saldo baru berubah setelah diterima. Tunjukkan juga Tolak pada pembayaran Dimas, lalu lihat statusnya di tab Semua.
   - Pengirim bisa membatalkan pembayaran selama masih menunggu.
7. **Laporan PDF (6).** Menu Laporan: unduh laporan bulanan (A4, header kos, ringkasan, saldo, saran, daftar pengeluaran dan pembayaran). Dari pembayaran yang sudah diterima, unduh kuitansi (A5, nomor `PA-YYYYMM-0001`).
8. **Role dan hak akses (4).**
   - Wildan (anggota) membuka pengeluaran buatan Hilman: tombol edit/hapus tidak ada; membuka URL edit langsung mendapat 403.
   - Hilman membuka `/houses/2` (bukan anggota): 403.
   - Pengaturan kos (hanya bendahara): edit info dan rekening, jadikan anggota bendahara, keluarkan anggota. Mengeluarkan anggota yang saldonya belum nol ditolak dengan pesan yang jelas.
   - Hapus kos (hanya bendahara, di bagian bawah Pengaturan kos): pada Keputih Gg. 2 ditolak karena saldo anggota belum nol. Untuk contoh yang berhasil, buat kos baru lalu hapus.
   - Gabung kos: daftar akun baru, masukkan kode `MLY7CQ`.
9. **Admin (2, 4).** Login sebagai admin: dashboard admin (jumlah pengguna, kos, dan transaksi bulan ini; grafik transaksi per bulan; 5 kategori terbanyak; kos terbaru), CRUD Kategori (menghapus kategori yang dipakai ditolak: "Kategori X dipakai N pengeluaran, jadi tidak bisa dihapus."), Pengguna (nonaktifkan Bima, lalu coba login sebagai Bima: "Akun ini dinonaktifkan admin."; aktifkan lagi), daftar semua kos. User biasa membuka `/admin` mendapat 403. Admin tidak ikut kos: membuka halaman kos atau membuat/gabung kos ditolak 403, tetapi tetap bisa mengunduh PDF laporan dari daftar semua kos.
10. **Responsif (7).** Buka DevTools, mode HP 375px: sidebar berubah jadi navigasi bawah dengan tombol + di tengah dan menu "Lainnya".
11. **MySQL, MVC, seeder (1, 5, 11, 12).** Tunjukkan `.env` (DB_CONNECTION=mysql), tabel di phpMyAdmin/HeidiSQL, struktur folder di bawah, dan `php artisan test` (94 tes lulus).

## Penjelasan file penting

### Model (`app/Models`)
- `User`: relasi `houses()` lewat pivot `house_members` (kolom `role`). Helper `isAdmin()`, `isMemberOf()`, `isTreasurerOf()`. `users.role` = admin/user untuk aplikasi, `house_members.role` = bendahara/anggota untuk tiap kos.
- `House`: `members()`, `expenses()`, `settlements()`, `generateInviteCode()` (6 huruf tanpa karakter mirip seperti O/0, I/1), `log()` untuk mencatat aktivitas.
- `Expense` dan `ExpenseShare`: satu pengeluaran dibayar satu orang (`paid_by`), dibagi ke beberapa orang di `expense_shares`. Jumlah bagian selalu sama dengan `amount`.
- `Settlement`: pembayaran antaranggota, status `pending`/`confirmed`/`rejected`. Hanya `confirmed` yang dihitung di saldo. `receiptNumber()` membuat nomor kuitansi.
- `Category`: dikelola admin, dipakai semua kos.
- `ActivityLog`: catatan aktivitas untuk beranda.
- Semua nominal disimpan sebagai rupiah utuh (`unsignedBigInteger`), tidak pernah float.

### Service (`app/Services`)
- `BalanceService`: inti aplikasi. Saldo tidak disimpan, selalu dihitung dari query agregat:
  saldo = total yang dia talangi - total bagiannya + pembayaran terkonfirmasi yang dia kirim - pembayaran terkonfirmasi yang dia terima.
  - `suggestions()`: greedy. Urutkan yang berutang dan yang menalangi dari terbesar, pasangkan, transfer sebesar nilai yang lebih kecil, ulangi. Hasilnya paling banyak n-1 transfer.
  - `splitEqually()`: bagi rata dalam rupiah utuh; sisa pembagian Rp1 per orang mulai dari id terkecil supaya hasil deterministik dan totalnya pas.
- `ExpenseService`: simpan/ubah pengeluaran beserta bagiannya dalam satu `DB::transaction`.
- `ExpenseStats`: data grafik per kategori dan 6 bulan terakhir.
- `MonthlyReport`: menyiapkan semua data laporan PDF bulanan.

### Controller (`app/Http/Controllers`)
Controller tipis: validasi di Form Request (`app/Http/Requests`), otorisasi di Policy, hitungan di Service.
- `HouseController` (buat, gabung pakai kode, beranda kos, pengaturan, hapus kos), `HouseMemberController` (ubah peran, keluarkan anggota beserta aturannya), `ExpenseController` (resource + salin bulan lalu), `BalanceController`, `SettlementController` (catat, terima, tolak, batal), `ReportController` (PDF bulanan dan kuitansi).
- `Admin/*`: dashboard, kategori, pengguna, kos.

### Hak akses
- Middleware `admin` (`EnsureUserIsAdmin`) untuk `/admin`; `EnsureUserIsActive` mengeluarkan pengguna yang dinonaktifkan meskipun sedang login.
- `HousePolicy`: lihat kos (anggota), ubah, kelola anggota, dan hapus kos (bendahara), unduh laporan (anggota atau admin).
- `ExpensePolicy`: tambah (anggota), ubah/hapus (bendahara atau pembuatnya).
- `SettlementPolicy`: terima/tolak (hanya penerima, selama menunggu), batal (hanya pengirim, selama menunggu), kuitansi (hanya yang sudah diterima).

### View PDF (`resources/views/pdf`)
- `monthly.blade.php`: laporan bulanan A4, dirender `barryvdh/laravel-dompdf`. Header tabel diulang di halaman berikutnya.
- `receipt.blade.php`: kuitansi A5 landscape.
- `styles.blade.php`: CSS bersama (dompdf tidak memuat Tailwind, jadi CSS-nya ditulis manual).

### Lain-lain
- `database/seeders/DemoSeeder.php`: data demo tiga bulan, tanggal tetap lewat `Carbon::setTestNow`.
- `routes/web.php`: semua route; pengeluaran memakai `Route::resource(...)->scoped()` supaya pengeluaran kos lain tidak bisa diakses lewat URL.
- `tests/`: 89 tes (perhitungan saldo dan greedy, hak akses, CRUD, PDF, admin).

## Pertanyaan yang mungkin muncul

- **Kenapa saldo tidak disimpan di tabel?** Supaya tidak pernah selisih. Setiap ubah atau hapus pengeluaran langsung tercermin tanpa sinkronisasi.
- **Kenapa pembayaran harus dikonfirmasi?** Penerima yang tahu uangnya benar-benar masuk. Selama menunggu, saldo belum berubah.
- **Kalau Rp100.000 dibagi 3?** 33.334, 33.333, 33.333. Rp1 sisanya diberikan ke anggota dengan id terkecil.
- **Kalau kos dihapus, datanya ke mana?** Hanya bendahara yang bisa, dan hanya kalau semua saldo nol dan tidak ada pembayaran yang menunggu. Pengeluaran, pembayaran, riwayat, beserta file nota dan bukti transfer ikut terhapus.
- **Bagaimana kalau ada anggota yang keluar?** Dia hanya bisa keluar kalau saldonya nol. Pengeluaran lama yang melibatkan dia dikunci (tidak bisa diubah atau dihapus), karena mengubahnya akan menggeser saldo orang yang sudah tidak ada. "Salin dari bulan lalu" juga hanya menyalin ke anggota yang masih ada, dan dibagi rata ulang kalau ada yang keluar.
- **Kenapa admin tidak bisa edit pengeluaran kos?** Admin mengelola aplikasi (kategori, pengguna), bukan isi kos. Hak di dalam kos mengikuti peran di `house_members`.
