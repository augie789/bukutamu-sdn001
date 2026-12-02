<?php
/** Halaman petugas Tata Usaha. */

function hanya_tu(): array { return wajib_peran('tata_usaha'); }

function r_tu_beranda(): void
{
    hanya_tu();
    $hari = hari_ini();
    $kunjungan = semua(SQL_KUNJUNGAN . ' WHERE k.tanggal = ? ORDER BY k.jam_datang DESC', [$hari]);
    $janji = semua(SQL_JANJI . ' WHERE j.waktu_janji >= ? AND j.waktu_janji < ? ORDER BY j.waktu_janji',
        ["$hari 00:00:00", date('Y-m-d', strtotime("$hari +1 day")) . ' 00:00:00']);
    $menunggu = (int)nilai("SELECT COUNT(*) FROM janji_temu WHERE status_janji = 'diajukan'");
    $jumlah_orang = array_sum(array_column($kunjungan, 'jumlah_orang'));
    render('tu/beranda', compact('kunjungan', 'janji', 'menunggu', 'jumlah_orang'));
}

// ------------------------------------------------------------ QR layar
function r_tu_layar(): void { hanya_tu(); render('tu/layar'); }

function r_tu_api_qr_layar(): void
{
    hanya_tu();
    if (!dalam_jam_layanan()) json_keluar(['aktif' => false, 'pesan' => 'Di luar jam layanan']);
    $token = token_layar();
    json_keluar(['aktif' => true, 'periode' => periode_sekarang(), 'sisa' => sisa_detik_periode(),
        'url' => url_penuh('/bt/' . $token)]);
}

// ------------------------------------------------------------ pindai QR janji
function r_tu_pindai(): void { hanya_tu(); render('tu/pindai', ['log' => baca_log_pindai()]); }

function r_tu_api_pindai(): void
{
    $p = hanya_tu();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_keluar(['sah' => false, 'pesan' => 'Metode tidak didukung.'], 405);
    $h = pindai_qr_janji((string)(input_json()['token'] ?? ''), $p);
    $j = $h['janji'];
    $info = $j ? ['kode' => $j['kode_janji'], 'nama' => $j['nama_tamu'], 'instansi' => $j['instansi_hubungan'],
        'dituju' => $j['pihak_nama'], 'keperluan' => $j['nama_keperluan'], 'jumlah' => (int)$j['jumlah_orang'],
        'status' => STATUS_JANJI[$j['status_janji']], 'jam' => $h['jam']] : null;
    json_keluar(['sah' => $h['sah'], 'pesan' => $h['pesan'], 'janji' => $info]);
}

// ------------------------------------------------------------ tamu tanpa HP
function r_tu_tamu_baru(): void
{
    hanya_tu();
    $isian = isian_kosong();
    $kesalahan = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$isian, $kesalahan] = isian_dari_form($_POST, false);
        if (!$kesalahan) {
            $k = ambil_kunjungan(catat_kunjungan($isian, 'diisikan_petugas'));
            flash("Kedatangan {$k['nama_tamu']} tercatat pukul " . fmt_jam($k['jam_datang']) . ". {$k['pihak_nama']} sudah diberi tahu.", 'sukses');
            alihkan('/tu/');
        }
        flash('Periksa kembali isian yang ditandai merah.', 'galat');
    }
    render('tu/tamu_baru', ['isian' => $isian, 'kesalahan' => $kesalahan, 'pihak' => daftar_pihak(), 'keperluan' => daftar_keperluan()]);
}

// ------------------------------------------------------------ data kunjungan
function r_tu_kunjungan(): void
{
    hanya_tu();
    $f = [];
    foreach (['cari', 'bulan', 'cara', 'jenis'] as $n) $f[$n] = trim((string)($_GET[$n] ?? ''));
    $where = ['1=1'];
    $p = [];
    if ($f['cari'] !== '') {
        $pola = '%' . $f['cari'] . '%';
        $where[] = '(t.nama_tamu LIKE ? OR t.instansi_hubungan LIKE ? OR t.no_hp LIKE ? OR k.keterangan_keperluan LIKE ?)';
        array_push($p, $pola, $pola, $pola, $pola);
    }
    if ($f['bulan'] !== '') {
        [$awal, $akhir] = rentang_bulan($f['bulan']);
        if ($awal) { $where[] = 'k.tanggal >= ? AND k.tanggal < ?'; array_push($p, $awal, $akhir); }
    }
    if (isset(CARA_CATAT[$f['cara']])) { $where[] = 'k.cara_catat = ?'; $p[] = $f['cara']; }
    if ($f['jenis'] !== '') { $where[] = 't.jenis_tamu = ?'; $p[] = $f['jenis']; }
    $w = implode(' AND ', $where);
    $total = (int)nilai("SELECT COUNT(*) FROM kunjungan_tamu k JOIN tamu t ON t.tamu_id = k.tamu_id WHERE $w", $p);
    $hal = info_halaman($total);
    $hal['items'] = semua(SQL_KUNJUNGAN . " WHERE $w ORDER BY k.tanggal IS NULL, k.tanggal DESC, k.jam_datang DESC,
        k.kunjungan_id DESC LIMIT {$hal['per']} OFFSET {$hal['offset']}", $p);
    render('tu/kunjungan', compact('hal', 'f'));
}

function info_halaman(int $total, int $per = 25): array
{
    $pages = max(1, (int)ceil($total / $per));
    $page = min(max(1, (int)($_GET['hal'] ?? 1)), $pages);
    return ['total' => $total, 'page' => $page, 'pages' => $pages, 'per' => $per, 'offset' => ($page - 1) * $per];
}

function r_tu_kunjungan_ubah(string $kid): void
{
    hanya_tu();
    $k = ambil_kunjungan((int)$kid) ?? tidak_ada();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $jml = (string)($_POST['jumlah_orang'] ?? '');
        $jml = preg_match('/^-?\d+$/', trim($jml)) ? max(1, (int)$jml) : (int)$k['jumlah_orang'];
        q('UPDATE kunjungan_tamu SET hasil_saran = ?, keterangan_keperluan = ?, nama_rombongan = ?, jumlah_orang = ? WHERE kunjungan_id = ?',
            [trim((string)($_POST['hasil_saran'] ?? '')), potong((string)($_POST['keterangan_keperluan'] ?? ''), 255),
                trim((string)($_POST['nama_rombongan'] ?? '')), $jml, $k['kunjungan_id']]);
        flash('Data kunjungan diperbarui.', 'sukses');
        alihkan('/tu/kunjungan');
    }
    render('tu/kunjungan_ubah', ['k' => $k]);
}

function r_tu_janji(): void
{
    hanya_tu();
    $status = (string)($_GET['status'] ?? '');
    $w = isset(STATUS_JANJI[$status]) ? 'WHERE j.status_janji = ?' : '';
    $p = $w ? [$status] : [];
    $hal = info_halaman((int)nilai("SELECT COUNT(*) FROM janji_temu j $w", $p));
    $hal['items'] = semua(SQL_JANJI . " $w ORDER BY j.waktu_janji DESC LIMIT {$hal['per']} OFFSET {$hal['offset']}", $p);
    render('tu/janji', compact('hal', 'status'));
}

// ------------------------------------------------------------ pengguna
function r_tu_pengguna(): void
{
    hanya_tu();
    render('tu/pengguna', ['daftar' => semua('SELECT * FROM pengguna ORDER BY aktif DESC, peran, nama')]);
}

function r_tu_pengguna_form(?string $pid = null): void
{
    $saya = hanya_tu();
    $pid = $pid !== null ? (int)$pid : null;
    if ($pid) {
        $p = satu('SELECT * FROM pengguna WHERE pengguna_id = ?', [$pid]) ?? tidak_ada();
    } else {
        $p = ['pengguna_id' => null, 'username' => '', 'nama' => '', 'jabatan' => '', 'peran' => 'guru', 'email' => '',
            'bisa_dituju' => 1, 'aktif' => 1];
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fm = $_POST;
        $username = strtolower(trim((string)($fm['username'] ?? '')));
        $sandi = (string)($fm['password'] ?? '');
        $galat = [];
        if ($username === '' || !ctype_alnum(str_replace(['_', '.'], '', $username)))
            $galat[] = 'Nama pengguna hanya boleh huruf, angka, titik, atau garis bawah.';
        $lain = nilai('SELECT pengguna_id FROM pengguna WHERE username = ?', [$username]);
        if ($lain && (int)$lain !== (int)$pid) $galat[] = 'Nama pengguna sudah dipakai.';
        if (trim((string)($fm['nama'] ?? '')) === '') $galat[] = 'Nama wajib diisi.';
        if (!isset(PERAN[$fm['peran'] ?? ''])) $galat[] = 'Pilih peran.';
        if ((!$pid || $sandi !== '') && strlen($sandi) < 8) $galat[] = 'Kata sandi minimal 8 karakter.';
        if ($pid === (int)$saya['pengguna_id'] && (($fm['peran'] ?? '') !== 'tata_usaha' || empty($fm['aktif'])))
            $galat[] = 'Anda tidak bisa menonaktifkan atau mengubah peran akun Anda sendiri.';
        if ($galat) {
            foreach ($galat as $g) flash($g, 'galat');
            // pertahankan isian
            $p = array_merge($p, ['username' => $username, 'nama' => (string)($fm['nama'] ?? ''), 'jabatan' => (string)($fm['jabatan'] ?? ''),
                'peran' => (string)($fm['peran'] ?? 'guru'), 'email' => (string)($fm['email'] ?? '')]);
        } else {
            $d = [$username, trim($fm['nama']), trim((string)($fm['jabatan'] ?? '')), $fm['peran'],
                trim((string)($fm['email'] ?? '')) ?: null, empty($fm['bisa_dituju']) ? 0 : 1, empty($fm['aktif']) ? 0 : 1];
            if ($pid) {
                q('UPDATE pengguna SET username = ?, nama = ?, jabatan = ?, peran = ?, email = ?, bisa_dituju = ?, aktif = ? WHERE pengguna_id = ?',
                    array_merge($d, [$pid]));
                if ($sandi !== '') q('UPDATE pengguna SET password_hash = ? WHERE pengguna_id = ?', [password_hash($sandi, PASSWORD_DEFAULT), $pid]);
            } else {
                q('INSERT INTO pengguna (username, nama, jabatan, peran, email, bisa_dituju, aktif, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    array_merge($d, [password_hash($sandi, PASSWORD_DEFAULT)]));
            }
            flash('Akun ' . trim($fm['nama']) . ' tersimpan.', 'sukses');
            alihkan('/tu/pengguna');
        }
    }
    render('tu/pengguna_form', ['p' => $p, 'baru' => !$pid]);
}

// ------------------------------------------------------------ keperluan
function r_tu_keperluan(): void
{
    hanya_tu();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $aksi = $_POST['aksi'] ?? '';
        $nama = trim((string)($_POST['nama_keperluan'] ?? ''));
        $kid = (int)($_POST['keperluan_id'] ?? 0);
        if ($aksi === 'tambah' && $nama !== '') {
            if (nilai('SELECT 1 FROM keperluan WHERE LOWER(nama_keperluan) = LOWER(?)', [$nama])) {
                flash('Keperluan itu sudah ada.', 'galat');
            } else {
                q('INSERT INTO keperluan (nama_keperluan) VALUES (?)', [mb_substr($nama, 0, 100)]);
                flash('Keperluan ditambahkan.', 'sukses');
            }
        } elseif ($aksi === 'ubah' && $kid && $nama !== '') {
            if (nilai('SELECT 1 FROM keperluan WHERE LOWER(nama_keperluan) = LOWER(?) AND keperluan_id <> ?', [$nama, $kid])) {
                flash('Keperluan itu sudah ada.', 'galat');
            } else {
                q('UPDATE keperluan SET nama_keperluan = ? WHERE keperluan_id = ?', [mb_substr($nama, 0, 100), $kid]);
                flash('Keperluan diperbarui.', 'sukses');
            }
        } elseif ($aksi === 'hapus' && $kid) {
            $dipakai = (int)nilai('SELECT (SELECT COUNT(*) FROM kunjungan_tamu WHERE keperluan_id = ?) + (SELECT COUNT(*) FROM janji_temu WHERE keperluan_id = ?)', [$kid, $kid]);
            if ($dipakai) flash("Tidak bisa dihapus: sudah dipakai di $dipakai data.", 'galat');
            else { q('DELETE FROM keperluan WHERE keperluan_id = ?', [$kid]); flash('Keperluan dihapus.', 'sukses'); }
        }
        alihkan('/tu/keperluan');
    }
    $daftar = semua('SELECT kp.*, COUNT(k.kunjungan_id) AS n FROM keperluan kp
        LEFT JOIN kunjungan_tamu k ON k.keperluan_id = kp.keperluan_id GROUP BY kp.keperluan_id, kp.nama_keperluan ORDER BY kp.keperluan_id');
    render('tu/keperluan', ['daftar' => $daftar]);
}

// ------------------------------------------------------------ impor Excel buku lama & label kelompok
function r_tu_impor(): void
{
    hanya_tu();
    require_once __DIR__ . '/impor_excel.php';
    $sudah = (int)nilai("SELECT COUNT(*) FROM kunjungan_tamu WHERE cara_catat = 'impor_buku_lama'");
    $sementara = STORAGE . '/impor_sementara.xlsx';
    $pratinjau = null;
    try {
        $aksi = $_POST['aksi'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aksi === 'label') {
            $b = $_FILES['berkas'] ?? null;
            if (!$b || $b['error'] !== UPLOAD_ERR_OK || !str_ends_with(strtolower($b['name']), '.csv')) {
                flash('Pilih file CSV label kelompok.', 'galat');
            } else {
                flash(impor_label($b['tmp_name']) . ' label kelompok kunjungan diperbarui.', 'sukses');
            }
            alihkan('/tu/impor');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aksi === 'impor') {
            if ($sudah) flash('Data buku lama sudah pernah diimpor.', 'galat');
            elseif (!is_file($sementara)) flash('Unggah file Excel terlebih dahulu.', 'galat');
            else {
                [$baris, $orang] = impor_buku_lama($sementara);
                @unlink($sementara);
                flash("Impor selesai: $baris kunjungan, $orang orang.", 'sukses');
            }
            alihkan('/tu/impor');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $b = $_FILES['berkas'] ?? null;
            if (!$b || $b['error'] !== UPLOAD_ERR_OK || !str_ends_with(strtolower($b['name']), '.xlsx')) {
                flash('Pilih file Excel (.xlsx).', 'galat');
                alihkan('/tu/impor');
            }
            move_uploaded_file($b['tmp_name'], $sementara);
        }
        if (is_file($sementara)) {
            $data = baca_excel($sementara);
            $pratinjau = ['baris' => count($data), 'orang' => array_sum(array_column($data, 'jumlah_orang')),
                'dengan_hp' => count(array_filter($data, fn($r) => $r['no_hp'])),
                'tanpa_tanggal' => count(array_filter($data, fn($r) => !$r['tanggal'])),
                'contoh' => array_slice($data, 0, 12)];
        }
    } catch (Throwable $e) {
        if (db()->inTransaction()) db()->rollBack();
        @unlink($sementara);
        flash('File tidak dapat dibaca: ' . $e->getMessage(), 'galat');
        alihkan('/tu/impor');
    }
    render('tu/impor', compact('sudah', 'pratinjau'));
}
