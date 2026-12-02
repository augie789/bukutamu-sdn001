<?php
/** Halaman tamu: janji temu daring, cek janji, buku tamu mandiri, kuesioner SUS. Tanpa akun. */

function r_publik_beranda(): void { render('publik/beranda'); }

function r_publik_janji_baru(): void
{
    $isian = isian_kosong();
    $kesalahan = [];
    $waktu_teks = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$isian, $kesalahan] = isian_dari_form($_POST);
        $waktu_teks = (string)($_POST['waktu_janji'] ?? '');
        [$waktu, $galat] = validasi_waktu_janji($waktu_teks);
        if ($galat) $kesalahan['waktu_janji'] = $galat;
        if (!$kesalahan) {
            $j = ajukan_janji($isian, $waktu);
            $_SESSION['kode_baru'] = $j['kode_janji'];
            alihkan('/janji/terkirim');
        }
        flash('Periksa kembali isian yang ditandai merah.', 'galat');
    }
    render('publik/janji_baru', ['isian' => $isian, 'kesalahan' => $kesalahan, 'waktu_teks' => $waktu_teks,
        'pihak' => daftar_pihak(), 'keperluan' => daftar_keperluan()]);
}

function r_publik_janji_terkirim(): void
{
    $kode = $_SESSION['kode_baru'] ?? '';
    if (!$kode) alihkan('/janji/cek');
    $janji = ambil_janji_kode($kode) ?? tidak_ada();
    render('publik/janji_terkirim', ['janji' => $janji]);
}

function janji_dari_form(): array
{
    $kode = strtoupper(trim((string)($_POST['kode'] ?? '')));
    $no_hp = normalisasi_hp((string)($_POST['no_hp'] ?? ''));
    $j = $kode !== '' ? ambil_janji_kode($kode) : null;
    if ($j && $j['no_hp'] === $no_hp) return [$j, $kode, $no_hp];
    return [null, $kode, $no_hp];
}

function r_publik_janji_cek(): void
{
    $janji = null;
    $kode = (string)($_GET['kode'] ?? '');
    $no_hp = '';
    $qr = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$janji, $kode, $no_hp] = janji_dari_form();
        if (!$janji) flash('Kode janji atau nomor HP tidak cocok.', 'galat');
        elseif (punya_qr($janji)) $qr = $janji['token_qr'];
    }
    render('publik/janji_cek', compact('janji', 'kode', 'no_hp', 'qr'));
}

function r_publik_janji_batal(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('/janji/cek');
    [$janji, $kode, $no_hp] = janji_dari_form();
    if (!$janji) {
        flash('Kode janji atau nomor HP tidak cocok.', 'galat');
        alihkan('/janji/cek');
    }
    try {
        batalkan_janji($janji);
        flash('Janji temu sudah dibatalkan.', 'sukses');
        $janji = ambil_janji((int)$janji['janji_id']);
    } catch (StatusTidakValid $e) {
        flash($e->getMessage(), 'galat');
    }
    $qr = null;
    render('publik/janji_cek', compact('janji', 'kode', 'no_hp', 'qr'));
}

// ------------------------------------------------------------- buku tamu mandiri
/** Tujuan QR di layar TU. Token dicek di server setiap kali dipindai. */
function r_publik_pindai_layar(string $token): void
{
    [$sah, $alasan] = cek_token_layar($token);
    if ($sah && !dalam_jam_layanan()) [$sah, $alasan] = [false, 'Buku tamu hanya dapat diisi pada jam layanan sekolah.'];
    if (!$sah) pesan('QR tidak dapat dipakai', $alasan, 'galat', 400);
    $_SESSION['bt_mulai'] = time();
    alihkan('/bukutamu');
}

function r_publik_bukutamu(): void
{
    $batas = BATAS_ISI_BUKU_TAMU_MENIT;
    if (!sesi_buku_tamu_sah()) {
        unset($_SESSION['bt_mulai']);
        pesan('Silakan pindai QR di meja Tata Usaha', "Buku tamu dibuka dengan memindai QR di layar meja Tata Usaha dan harus dikirim dalam $batas menit. Silakan pindai ulang QR terbaru.", 'info', 403);
    }
    $isian = isian_kosong();
    $kesalahan = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$isian, $kesalahan] = isian_dari_form($_POST);
        if (!$kesalahan) {
            $kid = catat_kunjungan($isian, 'buku_tamu_mandiri');
            unset($_SESSION['bt_mulai']);
            $_SESSION['kunjungan_baru'] = $kid;
            alihkan('/bukutamu/selesai');
        }
        flash('Periksa kembali isian yang ditandai merah.', 'galat');
    }
    $sisa_detik = $batas * 60 - (time() - $_SESSION['bt_mulai']);
    render('publik/bukutamu', ['isian' => $isian, 'kesalahan' => $kesalahan, 'sisa_detik' => $sisa_detik,
        'pihak' => daftar_pihak(), 'keperluan' => daftar_keperluan()]);
}

function r_publik_bukutamu_selesai(): void
{
    $kid = $_SESSION['kunjungan_baru'] ?? null;
    unset($_SESSION['kunjungan_baru']);
    $k = $kid ? ambil_kunjungan((int)$kid) : null;
    if (!$k) alihkan('/');
    render('publik/bukutamu_selesai', ['k' => $k]);
}

/** Isian otomatis bagi tamu yang nomor HP-nya sudah tercatat. Hanya dari sesi buku tamu sah atau petugas TU. */
function r_publik_api_tamu_dikenal(): void
{
    $p = pengguna();
    $petugas = $p && $p['peran'] === 'tata_usaha';
    if (!($petugas || sesi_buku_tamu_sah())) json_keluar(['ditemukan' => false], 403);
    $d = tamu_dikenal((string)(input_json()['no_hp'] ?? ''));
    json_keluar(['ditemukan' => (bool)$d] + ($d ?? []));
}

// ------------------------------------------------------------- SUS
function r_publik_sus(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $responden = (string)($_POST['responden'] ?? '');
        $jawaban = [];
        for ($i = 1; $i <= 10; $i++) $jawaban[] = (int)($_POST["q$i"] ?? 0);
        $ok = isset(SUS_RESPONDEN[$responden]) && count(array_filter($jawaban, fn($x) => $x >= 1 && $x <= 5)) === 10;
        if (!$ok) {
            flash('Mohon jawab semua pertanyaan dan pilih peran Anda.', 'galat');
        } else {
            sus_simpan($responden, $jawaban);
            pesan('Terima kasih!', 'Jawaban kuesioner Anda sudah tersimpan.', 'sukses');
        }
    }
    render('publik/sus');
}
