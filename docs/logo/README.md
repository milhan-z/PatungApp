# Logo PatungApp

Satu koin dibelah dua, lalu separuhnya bergeser. Koin utuh adalah satu tagihan, dan dua belahan yang bergeser adalah bagian yang dibayar masing-masing orang. Itulah patungan.

![Tampilan ikon di layar HP, Android, dan tab browser](mockup.png)

## Dasar desain

Pedoman yang dipakai:

- **Apple Human Interface Guidelines, App icons:** satu ide inti dengan bentuk sesedikit mungkin, latar polos atau gradasi halus, tanpa garis tipis dan sudut tajam. Ikon digambar persegi penuh karena sistem yang membulatkan sudutnya.
- **Android adaptive icons:** hanya lingkaran 66 dari 108 dp di tengah (61%) yang dijamin tidak terpotong.
- **Ikon maskable PWA:** isi penting berada di lingkaran 80% di tengah.

Karena itu, gambar inti dibuat muat di lingkaran berdiameter 600 dari kanvas 1024 (58%), sehingga aman di semua bentuk potongan.

![Konstruksi](konstruksi.png)

| Ukuran | Nilai (kanvas 1024) |
|---|---|
| Jari-jari koin | 236 |
| Lebar celah | 40 |
| Geser tiap belahan | 52 (kiri naik, kanan turun) |
| Pembulatan sudut potongan | 14 |

## File

| File | Pakai untuk |
|---|---|
| `logo.svg` | Logo di latar terang: belahan kiri hijau tua, kanan emas |
| `logo-putih.svg` | Logo di latar gelap: belahan kiri putih, kanan emas |
| `logo-satu-warna.svg` | Cetak satu warna atau stempel |
| `ikon-aplikasi.svg`, `ikon-aplikasi-1024.png` | Ikon aplikasi persegi penuh (sudut dibulatkan oleh sistem) |
| `mockup.png`, `konstruksi.png` | Gambar pratinjau dan konstruksi |

Di aplikasi:

| File | Isi |
|---|---|
| `public/favicon.svg` | Ikon tab browser, kotak bersudut bulat, gambar inti diperbesar supaya jelas di 16 px |
| `public/apple-touch-icon.png` | Ikon layar utama iPhone (180 px) |
| `public/icons/icon-192.png`, `icon-512.png` | Ikon PWA biasa |
| `public/icons/icon-maskable-512.png` | Ikon Android/PWA yang dipotong sistem; gambar inti dikecilkan ke 80% |
| `public/site.webmanifest` | Nama, warna, dan daftar ikon saat aplikasi dipasang ke layar utama |
| `resources/views/components/logo.blade.php` | Komponen `<x-logo />`; belahan kiri ikut warna teks, belahan kanan emas |

## Warna

| Nama | Hex |
|---|---|
| Hijau tua | `#1F3A32` |
| Hijau gradasi atas (latar ikon) | `#2C5446` |
| Emas | `#D19A35` |
| Putih hangat | `#F7F7F5` |

## Aturan pakai

- Jangan diputar, dibalik, diberi bayangan, atau warnanya ditukar (emas selalu di belahan kanan).
- Ruang kosong di sekeliling logo minimal selebar celah di tengahnya.
- Ukuran terkecil 16 px.
- Bersama tulisan, pakai "PatungApp" dengan Plus Jakarta Sans tebal, jarak 8 px dari logo.
