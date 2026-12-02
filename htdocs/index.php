<?php
/** Buku Tamu Digital & Janji Temu Berbasis Web dengan QR Code — SDN 001 Loa Janan Ilir (versi PHP). */
require __DIR__ . '/config.php';
require __DIR__ . '/inc/inti.php';
require __DIR__ . '/inc/layanan.php';
require __DIR__ . '/inc/tampilan.php';

set_exception_handler(function (Throwable $e) {
    http_response_code(500);
    $tabel = str_contains($e->getMessage(), "doesn't exist");
    echo '<h2>Terjadi kesalahan</h2><p>' . ($tabel ? 'Tabel basis data belum ada. Impor file <b>database.sql</b> lewat phpMyAdmin.'
        : 'Silakan coba lagi. Jika terus terjadi, periksa pengaturan di config.php.') . '</p><p style="color:#888">'
        . htmlspecialchars($e->getMessage()) . '</p>';
});

ini_set('session.use_strict_mode', '1');
ini_set('session.gc_maxlifetime', (string)(30 * 86400));
session_name('bukutamu');
session_set_cookie_params(['path' => dasar_path() . '/', 'httponly' => true, 'samesite' => 'Lax']);
session_start();

// ------------------------------------------------------------------ jalur
if (isset($_GET['r'])) {
    $jalur = '/' . ltrim((string)$_GET['r'], '/');
} else {
    $jalur = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $dasar = dasar_path();
    if ($dasar !== '' && str_starts_with($jalur, $dasar)) $jalur = substr($jalur, strlen($dasar));
    if ($jalur === '/index.php') $jalur = '/';
    $jalur = $jalur === '' ? '/' : rawurldecode($jalur);
}
$metode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$POST = $metode === 'POST';
if ($POST) cek_csrf();

// Janji yang lewat masa berlaku otomatis 'tidak hadir'
try { tandai_tidak_hadir(); } catch (PDOException $e) { /* tabel belum dibuat */ }

$RUTE = [
    // publik
    '#^/$#' => 'publik/beranda',
    '#^/janji/baru$#' => 'publik/janji_baru',
    '#^/janji/terkirim$#' => 'publik/janji_terkirim',
    '#^/janji/cek$#' => 'publik/janji_cek',
    '#^/janji/batal$#' => 'publik/janji_batal',
    '#^/bt/([^/]+)$#' => 'publik/pindai_layar',
    '#^/bukutamu$#' => 'publik/bukutamu',
    '#^/bukutamu/selesai$#' => 'publik/bukutamu_selesai',
    '#^/api/tamu-dikenal$#' => 'publik/api_tamu_dikenal',
    '#^/sus$#' => 'publik/sus',
    // akun
    '#^/masuk$#' => 'auth/masuk',
    '#^/keluar$#' => 'auth/keluar',
    '#^/akun/sandi$#' => 'auth/sandi',
    // tata usaha
    '#^/tu/?$#' => 'tu/beranda',
    '#^/tu/layar$#' => 'tu/layar',
    '#^/tu/api/qr-layar$#' => 'tu/api_qr_layar',
    '#^/tu/pindai$#' => 'tu/pindai',
    '#^/tu/api/pindai$#' => 'tu/api_pindai',
    '#^/tu/tamu-baru$#' => 'tu/tamu_baru',
    '#^/tu/kunjungan$#' => 'tu/kunjungan',
    '#^/tu/kunjungan/(\d+)$#' => 'tu/kunjungan_ubah',
    '#^/tu/janji$#' => 'tu/janji',
    '#^/tu/pengguna$#' => 'tu/pengguna',
    '#^/tu/pengguna/baru$#' => 'tu/pengguna_form',
    '#^/tu/pengguna/(\d+)$#' => 'tu/pengguna_form',
    '#^/tu/keperluan$#' => 'tu/keperluan',
    '#^/tu/impor$#' => 'tu/impor',
    // guru / pihak yang dituju
    '#^/guru/?$#' => 'guru/beranda',
    '#^/guru/janji/(\d+)/(setujui|tolak|jadwal-ulang)$#' => 'guru/tanggapi',
    '#^/guru/kunjungan/(\d+)/hasil$#' => 'guru/isi_hasil',
    '#^/guru/api/kedatangan$#' => 'guru/api_kedatangan',
    // pimpinan
    '#^/dashboard$#' => 'kepsek/dashboard',
    '#^/laporan$#' => 'kepsek/laporan',
    '#^/sus/hasil$#' => 'kepsek/sus_hasil',
];

foreach ($RUTE as $pola => $aksi) {
    if (preg_match($pola, $jalur, $m)) {
        [$berkas, $fungsi] = explode('/', $aksi);
        require_once __DIR__ . "/inc/rute_$berkas.php";
        $ARG = array_slice($m, 1);
        ('r_' . $berkas . '_' . $fungsi)(...$ARG);
        exit;
    }
}
tidak_ada();
