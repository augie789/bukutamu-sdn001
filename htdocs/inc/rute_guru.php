<?php
/** Halaman guru / pihak yang dituju: tanggapi janji temu, terima pemberitahuan, isi catatan hasil. */

function r_guru_beranda(): void
{
    $p = wajib_pihak_dituju();
    $pid = $p['pengguna_id'];
    $hari = hari_ini();
    $awal = "$hari 00:00:00";
    $besok = date('Y-m-d', strtotime("$hari +1 day")) . ' 00:00:00';
    $menunggu = semua(SQL_JANJI . " WHERE j.pengguna_id = ? AND j.status_janji = 'diajukan' ORDER BY j.waktu_janji", [$pid]);
    $hari_ini_list = semua(SQL_JANJI . " WHERE j.pengguna_id = ? AND j.waktu_janji >= ? AND j.waktu_janji < ?
        AND j.status_janji IN ('disetujui', 'dijadwalkan_ulang', 'hadir', 'tidak_hadir') ORDER BY j.waktu_janji", [$pid, $awal, $besok]);
    $akan_datang = semua(SQL_JANJI . " WHERE j.pengguna_id = ? AND j.waktu_janji >= ?
        AND j.status_janji IN ('disetujui', 'dijadwalkan_ulang') ORDER BY j.waktu_janji LIMIT 20", [$pid, $besok]);
    $kedatangan = semua(SQL_KUNJUNGAN . ' WHERE k.pengguna_id = ? AND k.tanggal = ? ORDER BY k.jam_datang DESC', [$pid, $hari]);
    $riwayat = semua(SQL_KUNJUNGAN . ' WHERE k.pengguna_id = ? AND k.tanggal < ? ORDER BY k.tanggal DESC, k.jam_datang DESC LIMIT 15', [$pid, $hari]);
    $id_terakhir = $kedatangan ? max(array_column($kedatangan, 'kunjungan_id')) : 0;
    render('guru/beranda', compact('p', 'menunggu', 'hari_ini_list', 'akan_datang', 'kedatangan', 'riwayat', 'id_terakhir'));
}

function r_guru_tanggapi(string $jid, string $aksi): void
{
    $p = wajib_pihak_dituju();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('/guru/');
    $j = ambil_janji((int)$jid) ?? tidak_ada();
    if ((int)$j['pengguna_id'] !== (int)$p['pengguna_id']) tolak_akses();
    $catatan = trim((string)($_POST['catatan'] ?? ''));
    try {
        if ($aksi === 'setujui') {
            tanggapi_janji($j, $p, 'setujui', $catatan);
            flash("Janji dengan {$j['nama_tamu']} disetujui. QR konfirmasi sudah dibuat untuk tamu.", 'sukses');
        } elseif ($aksi === 'tolak') {
            tanggapi_janji($j, $p, 'tolak', $catatan);
            flash("Janji dengan {$j['nama_tamu']} ditolak.", 'info');
        } else {
            [$waktu, $galat] = validasi_waktu_janji((string)($_POST['waktu_baru'] ?? ''));
            if ($galat) flash($galat, 'galat');
            else {
                tanggapi_janji($j, $p, 'jadwal-ulang', $catatan, $waktu);
                flash("Janji dengan {$j['nama_tamu']} dijadwalkan ulang.", 'sukses');
            }
        }
    } catch (StatusTidakValid $e) {
        flash($e->getMessage(), 'galat');
    }
    alihkan('/guru/');
}

function r_guru_isi_hasil(string $kid): void
{
    $p = wajib_pihak_dituju();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('/guru/');
    $k = ambil_kunjungan((int)$kid) ?? tidak_ada();
    if ((int)$k['pengguna_id'] !== (int)$p['pengguna_id']) tolak_akses();
    q('UPDATE kunjungan_tamu SET hasil_saran = ? WHERE kunjungan_id = ?', [trim((string)($_POST['hasil_saran'] ?? '')), $k['kunjungan_id']]);
    flash('Catatan hasil kunjungan tersimpan.', 'sukses');
    alihkan('/guru/', [], '#kedatangan');
}

/** Dipanggil berkala oleh halaman guru untuk pemberitahuan kedatangan tamu. */
function r_guru_api_kedatangan(): void
{
    $p = pengguna();
    if (!$p || !$p['bisa_dituju']) json_keluar(['galat' => 'tidak berhak'], 403);
    $sejak = (int)($_GET['sejak'] ?? 0);
    $baru = semua(SQL_KUNJUNGAN . ' WHERE k.pengguna_id = ? AND k.tanggal = ? AND k.kunjungan_id > ? ORDER BY k.kunjungan_id',
        [$p['pengguna_id'], hari_ini(), $sejak]);
    $menunggu = (int)nilai("SELECT COUNT(*) FROM janji_temu WHERE pengguna_id = ? AND status_janji = 'diajukan'", [$p['pengguna_id']]);
    json_keluar(['menunggu' => $menunggu, 'waktu' => date('H.i'), 'kedatangan' => array_map(fn($k) => [
        'id' => (int)$k['kunjungan_id'], 'nama' => $k['nama_tamu'], 'instansi' => $k['instansi_hubungan'],
        'jam' => $k['jam_datang'] ? fmt_jam($k['jam_datang']) : '', 'jumlah' => (int)$k['jumlah_orang'],
        'keperluan' => $k['nama_keperluan'] ?? ''], $baru)]);
}
