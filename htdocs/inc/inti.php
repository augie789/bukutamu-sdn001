<?php
/** Fungsi inti: basis data, waktu, URL, sesi, CSRF, pesan, tampilan, hak akses. */

date_default_timezone_set(ZONA_WAKTU);
define('STORAGE', dirname(__DIR__) . '/storage');

// ------------------------------------------------------------------ konstanta
const PERAN = [
    'tata_usaha' => 'Petugas Tata Usaha',
    'guru' => 'Guru / Tenaga Kependidikan',
    'kepala_sekolah' => 'Kepala Sekolah',
];
const JENIS_TAMU = ['Kesehatan', 'Instansi pemerintah', 'Perguruan tinggi', 'Perusahaan', 'Orang tua/komite', 'Lainnya'];
const CARA_CATAT = [
    'qr_janji_temu' => 'QR janji temu',
    'buku_tamu_mandiri' => 'Buku tamu mandiri',
    'diisikan_petugas' => 'Diisikan petugas',
    'impor_buku_lama' => 'Impor buku lama',
];
const STATUS_JANJI = [
    'diajukan' => 'Diajukan',
    'disetujui' => 'Disetujui',
    'dijadwalkan_ulang' => 'Dijadwalkan ulang',
    'ditolak' => 'Ditolak',
    'dibatalkan' => 'Dibatalkan',
    'hadir' => 'Hadir',
    'tidak_hadir' => 'Tidak hadir',
];
const NAMA_HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
const NAMA_BULAN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember'];

// ------------------------------------------------------------------ basis data
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('<h2>Tidak dapat terhubung ke basis data.</h2><p>Periksa isian DB_HOST, DB_NAME, DB_USER, DB_PASS di file config.php.</p><p style="color:#888">'
                . htmlspecialchars($e->getMessage()) . '</p>');
        }
    }
    return $pdo;
}

function q(string $sql, array $p = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($p);
    return $st;
}

function semua(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function satu(string $sql, array $p = []): ?array { $r = q($sql, $p)->fetch(); return $r ?: null; }
function nilai(string $sql, array $p = []) { return q($sql, $p)->fetchColumn(); }

// ------------------------------------------------------------------ waktu
function sekarang(): string { return date('Y-m-d H:i:s'); }
function hari_ini(): string { return date('Y-m-d'); }

function dalam_jam_layanan(?int $ts = null): bool
{
    if (ABAIKAN_JAM_LAYANAN) return true;
    $ts = $ts ?? time();
    if (!in_array((int)date('N', $ts), HARI_LAYANAN, true)) return false;
    $j = date('H:i', $ts);
    return JAM_LAYANAN_MULAI <= $j && $j <= JAM_LAYANAN_SELESAI;
}

/** Janji temu hanya boleh pada hari & jam layanan (tidak diabaikan saat demo). */
function waktu_janji_valid(string $waktu): bool
{
    $ts = strtotime($waktu);
    if (!in_array((int)date('N', $ts), HARI_LAYANAN, true)) return false;
    $j = date('H:i', $ts);
    return JAM_LAYANAN_MULAI <= $j && $j < JAM_LAYANAN_SELESAI;
}

function fmt_tanggal(?string $d, bool $dengan_hari = true): string
{
    if (!$d) return '–';
    $ts = strtotime($d);
    $teks = (int)date('j', $ts) . ' ' . NAMA_BULAN[(int)date('n', $ts)] . ' ' . date('Y', $ts);
    return $dengan_hari ? NAMA_HARI[(int)date('N', $ts) - 1] . ', ' . $teks : $teks;
}

function fmt_jam(?string $t): string
{
    if (!$t) return '–';
    return date('H.i', strtotime(strlen($t) <= 8 ? "2000-01-01 $t" : $t));
}

function fmt_waktu(?string $dt): string { return $dt ? fmt_tanggal($dt) . ' pukul ' . fmt_jam($dt) : '–'; }

/** '2026-09' -> ['2026-09-01', '2026-10-01']; format salah -> [null, null] */
function rentang_bulan(?string $teks): array
{
    if (!$teks || !preg_match('/^(\d{4})-(\d{2})$/', $teks, $m) || $m[2] < 1 || $m[2] > 12) return [null, null];
    $awal = "$m[1]-$m[2]-01";
    return [$awal, date('Y-m-d', strtotime("$awal +1 month"))];
}

// ------------------------------------------------------------------ URL
function dasar_path(): string
{
    $d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return rtrim($d, '/');
}

function url(string $path = '/', array $args = []): string
{
    if (URL_RAPI) {
        $u = dasar_path() . $path;
        return $args ? $u . '?' . http_build_query($args) : $u;
    }
    return dasar_path() . '/index.php?' . http_build_query(['r' => $path] + $args);
}

function url_penuh(string $path, array $args = []): string
{
    $dasar = rtrim(BASE_URL, '/');
    if ($dasar === '') {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        $dasar = ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    } else {
        // BASE_URL sudah berisi folder; buang folder dari url()
        return $dasar . substr(url($path, $args), strlen(dasar_path()));
    }
    return $dasar . url($path, $args);
}

function aset(string $file): string { return dasar_path() . '/static/' . $file; }

function alihkan(string $path, array $args = [], string $anchor = ''): void
{
    header('Location: ' . url($path, $args) . $anchor);
    exit;
}

// ------------------------------------------------------------------ keluaran
function e($s): string { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8'); }

function json_keluar(array $data, int $kode = 200): void
{
    http_response_code($kode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function flash(string $pesan, string $kategori = 'info'): void { $_SESSION['_flash'][] = [$kategori, $pesan]; }

function ambil_flash(): array
{
    $d = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $d;
}

function render(string $view, array $data = [], int $kode = 200): void
{
    http_response_code($kode);
    extract($data);
    $layout = 'publik';
    $judul = 'Buku Tamu Digital';
    $skrip = '';
    $pita = '';
    ob_start();
    include __DIR__ . "/views/$view.php";
    $isi = ob_get_clean();
    include __DIR__ . "/views/_layout_$layout.php";
    exit;
}

function pesan(string $judul, string $pesan, string $jenis = 'info', int $kode = 200): void
{
    render('publik/pesan', compact('judul', 'pesan', 'jenis'), $kode);
}

function tolak_akses(): void { pesan('Akses ditolak', 'Anda tidak memiliki hak untuk membuka halaman ini.', 'galat', 403); }
function tidak_ada(): void { pesan('Halaman tidak ditemukan', 'Alamat yang Anda buka tidak tersedia.', 'galat', 404); }

// ------------------------------------------------------------------ CSRF
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}

function csrf_isian(): string { return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">'; }

function cek_csrf(): void
{
    $t = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRFTOKEN'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        pesan('Sesi kedaluwarsa', 'Formulir sudah terlalu lama dibuka atau sesi berakhir. Silakan muat ulang halaman lalu coba lagi.', 'galat', 400);
    }
}

function input_json(): array
{
    $d = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($d) ? $d : [];
}

// ------------------------------------------------------------------ pengguna & akses
function pengguna(): ?array
{
    static $p = false;
    if ($p === false) {
        $p = null;
        if (!empty($_SESSION['pid'])) {
            $p = satu('SELECT * FROM pengguna WHERE pengguna_id = ? AND aktif = 1', [$_SESSION['pid']]);
            if (!$p) unset($_SESSION['pid']);
        }
    }
    return $p;
}

function label_pengguna(array $p, string $awalan = ''): string
{
    $nama = $p[$awalan . 'nama'] ?? '';
    $jab = $p[$awalan . 'jabatan'] ?? '';
    if ($jab !== '' && mb_stripos($nama, $jab) === false) return "$nama — $jab";
    return $nama;
}

function wajib_masuk(): array
{
    $p = pengguna();
    if (!$p) {
        flash('Silakan masuk terlebih dahulu.', 'info');
        alihkan('/masuk', ['next' => $_SERVER['REQUEST_URI'] ?? '/']);
    }
    return $p;
}

function wajib_peran(string ...$peran): array
{
    $p = wajib_masuk();
    if (!in_array($p['peran'], $peran, true)) tolak_akses();
    return $p;
}

function wajib_pihak_dituju(): array
{
    $p = wajib_masuk();
    if (!$p['bisa_dituju']) tolak_akses();
    return $p;
}

function halaman_awal(array $p): string
{
    if ($p['peran'] === 'tata_usaha') return '/tu/';
    if ($p['peran'] === 'kepala_sekolah') return '/dashboard';
    return '/guru/';
}

/** Nomor HP hanya untuk petugas TU dan pihak yang dituju (UU No. 27/2022 PDP). */
function boleh_lihat_hp($pihak_id): bool
{
    $p = pengguna();
    if (!$p) return false;
    return $p['peran'] === 'tata_usaha' || ($pihak_id !== null && (int)$p['pengguna_id'] === (int)$pihak_id);
}

function samarkan_hp(?string $no): string
{
    if (!$no) return '–';
    return mb_substr($no, 0, 4) . str_repeat('•', max(strlen($no) - 6, 3)) . substr($no, -2);
}

/** Nama pada data impor buku lama hanya terlihat oleh petugas TU. */
function nama_tampil(array $k): string
{
    $p = pengguna();
    if ($k['cara_catat'] === 'impor_buku_lama' && !($p && $p['peran'] === 'tata_usaha')) return 'Tamu buku lama';
    return $k['nama_tamu'];
}

// ------------------------------------------------------------------ log
function tulis_log(string $file, string $baris): void
{
    @file_put_contents(STORAGE . '/' . $file, date('Y-m-d H:i:s') . ' | ' . $baris . "\n", FILE_APPEND | LOCK_EX);
}

/** InfinityFree tidak mengizinkan pengiriman surel, jadi isi surel dicatat di storage/log_surel.log. */
function kirim_surel(?string $tujuan, string $subjek, string $isi): void
{
    if (!$tujuan) return;
    tulis_log('log_surel.log', "(surel tidak dikirim di hosting gratis) ke $tujuan | $subjek\n$isi");
}

function catat_pindai(string $hasil, string $jenis, string $alasan, string $petugas = '-', string $kode = '-'): void
{
    tulis_log('log_pindai.log', "$hasil | $jenis | $alasan | kode=$kode | petugas=$petugas");
}

function baca_log_pindai(int $jumlah = 15): array
{
    $path = STORAGE . '/log_pindai.log';
    if (!is_file($path)) return [];
    $baris = array_slice(preg_split('/\R/', trim(file_get_contents($path))), -$jumlah);
    $hasil = [];
    foreach (array_reverse($baris) as $b) {
        $bg = array_map('trim', explode('|', $b));
        if (count($bg) >= 6) {
            $hasil[] = ['waktu' => $bg[0], 'hasil' => $bg[1], 'jenis' => $bg[2], 'alasan' => $bg[3],
                'kode' => str_replace('kode=', '', $bg[4]), 'petugas' => str_replace('petugas=', '', $bg[5])];
        }
    }
    return $hasil;
}
