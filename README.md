# Sistem Buku Tamu Digital dan Janji Temu Berbasis Web dengan QR Code — SDN 001 Loa Janan Ilir

Capstone Project 2026 — skema **EPD (Engineering Process Design)**
Program Studi D3 Teknik Informatika, Jurusan Teknologi Informasi, Politeknik Negeri Samarinda
Developer: **Augie Fajar Setiawan (246152038)**
Mitra: **SDN 001 Loa Janan Ilir, Samarinda**

Bagian dari Capstone kelompok *Rancang Bangun Sistem Informasi Perpustakaan dan Layanan Kunjungan Tamu Berbasis Web pada SDN 001 Loa Janan Ilir, Samarinda*.

## Fitur

| Peran | Fitur |
|---|---|
| Tamu (tanpa akun) | Buku tamu mandiri dari HP dengan memindai QR di layar tata usaha, pengajuan janji temu daring, cek status janji dan QR konfirmasi, kuesioner SUS |
| Tata Usaha | Layar QR buku tamu (berganti tiap 5 menit), pindai QR konfirmasi janji temu, isi buku tamu untuk tamu tanpa HP, daftar & ubah kunjungan, impor data buku kunjungan lama (.xlsx), kelola pengguna dan keperluan |
| Guru | Menanggapi janji temu (setujui / jadwalkan ulang / tolak), menerima pemberitahuan kedatangan tamu |
| Kepala Sekolah | Dashboard rekap kunjungan, laporan bulanan, label kelompok kunjungan (hasil skema Scientific Method), hasil SUS |

**Keamanan QR**
- QR layar tata usaha: token HMAC-SHA256 per periode (default 5 menit), hanya aktif pada jam layanan.
- QR janji temu: token unik, berlaku hanya pada tanggal janji (mulai 60 menit sebelum jam janji sampai jam layanan berakhir) dan hanya bisa dipakai sekali.

## Teknologi

- PHP 8 (tanpa framework), arsitektur client-server
- MySQL / MariaDB — 5 tabel: `pengguna`, `tamu`, `keperluan`, `janji_temu`, `kunjungan_tamu`
- html5-qrcode (pemindai kamera), qrcode.js (pembuat QR), Chart.js (dashboard)

## Struktur

```
htdocs/              isi web (unggah ke folder htdocs / public_html)
  index.php          router utama
  config.php         konfigurasi database, jam layanan, aturan QR
  inc/               logika aplikasi (rute per peran, layanan, impor Excel)
  inc/views/         tampilan (publik, auth, tu, guru, kepsek)
  static/            CSS, JS, font, pustaka pihak ketiga
  storage/           log pemindaian dan surel
database/schema.sql  skema 5 tabel + 21 akun awal + 6 kategori keperluan
PANDUAN.txt          panduan hosting di InfinityFree
```

## Instalasi singkat

1. Buat database MySQL, lalu impor `database/schema.sql` (phpMyAdmin → Import).
2. Unggah isi folder `htdocs/` ke server (termasuk file `.htaccess`).
3. Ubah `htdocs/config.php`: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan isi `SECRET_KEY` dengan string acak.
4. Buka situs → **Petugas** → masuk dengan akun awal (`tu1`, `kepsek`, `walikelas1a`, …). Segera ganti kata sandi bawaan lewat menu **Ganti sandi**.
5. Impor data buku kunjungan lama lewat **Tata Usaha → Impor Data** (file .xlsx lembar "Buku Tamu").

Untuk demo di luar jam layanan (07:00–15:00, Senin–Sabtu), ubah `ABAIKAN_JAM_LAYANAN` menjadi `true`. Kamera pemindai QR hanya menyala bila situs dibuka lewat `https://`.

Panduan lengkap: lihat [PANDUAN.txt](PANDUAN.txt).

## Catatan data

Data kunjungan lama sekolah (nama dan nomor HP tamu) **tidak** disimpan di repositori ini karena berisi data pribadi. Data tersebut diimpor langsung di server melalui fitur impor.
