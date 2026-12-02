<?php
/**
 * KONFIGURASI — Buku Tamu Digital SDN 001 Loa Janan Ilir
 * Ubah 4 baris DB_ di bawah sesuai data MySQL dari panel InfinityFree.
 */

// ====== DATABASE (WAJIB DIUBAH) ======
define('DB_HOST', 'sqlXXX.infinityfree.com');   // MySQL Hostname
define('DB_NAME', 'if0_XXXXXXXX_bukutamu');     // MySQL Database Name
define('DB_USER', 'if0_XXXXXXXX');              // MySQL Username
define('DB_PASS', 'sandi_akun_hosting');        // MySQL Password

// ====== KEAMANAN ======
// Sudah diisi acak otomatis. Boleh dibiarkan.
define('SECRET_KEY', 'GANTI_DENGAN_STRING_ACAK_MIN_32_KARAKTER');

// ====== ALAMAT ======
// Kosongkan = otomatis memakai alamat yang sedang dibuka.
// Contoh: 'https://bukutamu-sdn001.infinityfreeapp.com'
define('BASE_URL', '');
// true = alamat rapi (/tu/pindai). Jika muncul error 404 di semua halaman selain beranda, ubah ke false.
define('URL_RAPI', true);

// ====== IDENTITAS SEKOLAH ======
define('NAMA_SEKOLAH', 'SDN 001 Loa Janan Ilir');
define('ALAMAT_SEKOLAH', 'Jl. KH. Harun Nafsi, Rapak Dalam, Loa Janan Ilir, Samarinda');
define('ZONA_WAKTU', 'Asia/Makassar'); // WITA

// ====== JAM & HARI LAYANAN (1 = Senin ... 6 = Sabtu, 7 = Minggu) ======
define('JAM_LAYANAN_MULAI', '07:00');
define('JAM_LAYANAN_SELESAI', '15:00');
define('HARI_LAYANAN', [1, 2, 3, 4, 5, 6]);
// true = abaikan jam layanan (untuk demo/uji di luar jam sekolah)
define('ABAIKAN_JAM_LAYANAN', false);

// ====== ATURAN QR (Tabel 1.3.3, menit) ======
define('PERIODE_QR_LAYAR_MENIT', 5);
define('BATAS_ISI_BUKU_TAMU_MENIT', 15);
define('QR_JANJI_MULAI_SEBELUM_MENIT', 60);

define('TARGET_SUS', 68);
