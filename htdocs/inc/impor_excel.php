<?php
/**
 * Impor data buku kunjungan lama dari file Excel sekolah (.xlsx).
 *
 * Kolom (lembar "Buku Tamu"):
 *   No | HARI / TANGGAL | NAMA / JABATAN / NIP / NO. HP | Jenis Tamu | Kategori Keperluan |
 *   Jumlah Orang | MAKSUD KUNJUNGAN | HASIL KUNJUNGAN DAN SARAN
 * Kolom identitas dipecah menjadi nama tamu, anggota rombongan, instansi, dan nomor HP (Tabel 1.3.5).
 */

/** Pembaca .xlsx sederhana (tanpa pustaka tambahan). Mengembalikan baris berisi nilai sel teks. */
function baca_lembar_xlsx(string $path, string $nama_lembar = 'Buku Tamu'): array
{
    if (!class_exists('ZipArchive')) throw new RuntimeException('Ekstensi ZIP PHP tidak tersedia di hosting.');
    $zip = new ZipArchive();
    if ($zip->open($path) !== true) throw new RuntimeException('File bukan Excel .xlsx yang valid.');

    $teks_bersama = [];
    if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
        $sx = simplexml_load_string($xml);
        foreach ($sx->si as $si) {
            if (isset($si->t)) $teks_bersama[] = (string)$si->t;
            else { $s = ''; foreach ($si->r as $r) $s .= (string)$r->t; $teks_bersama[] = $s; }
        }
    }
    // cari file lembar sesuai nama
    $wb = simplexml_load_string($zip->getFromName('xl/workbook.xml'));
    $rels = simplexml_load_string($zip->getFromName('xl/_rels/workbook.xml.rels'));
    $peta = [];
    foreach ($rels->Relationship as $r) $peta[(string)$r['Id']] = (string)$r['Target'];
    $target = null;
    foreach ($wb->sheets->sheet as $i => $sh) {
        $rid = (string)$sh->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
        if ($target === null) $target = $peta[$rid] ?? null;           // lembar pertama sebagai cadangan
        if ((string)$sh['name'] === $nama_lembar) { $target = $peta[$rid] ?? $target; break; }
    }
    if (!$target) throw new RuntimeException('Lembar kerja tidak ditemukan.');
    $target = ltrim(str_starts_with($target, '/') ? $target : 'xl/' . $target, '/');
    $sx = simplexml_load_string($zip->getFromName($target));
    $zip->close();

    $baris = [];
    foreach ($sx->sheetData->row as $row) {
        $isi = [];
        foreach ($row->c as $c) {
            preg_match('/^([A-Z]+)/', (string)$c['r'], $m);
            $kol = 0;
            foreach (str_split($m[1]) as $h) $kol = $kol * 26 + (ord($h) - 64);
            $t = (string)$c['t'];
            if ($t === 's') $v = $teks_bersama[(int)$c->v] ?? '';
            elseif ($t === 'inlineStr') $v = (string)$c->is->t;
            else $v = isset($c->v) ? (string)$c->v : '';
            $isi[$kol - 1] = $v;
        }
        if ($isi) {
            $penuh = [];
            for ($x = 0; $x < 8; $x++) $penuh[] = trim($isi[$x] ?? '');
            $baris[] = $penuh;
        }
    }
    return $baris;
}

/** 'Kamis 25-05-17' -> ['Kamis', '2017-05-25']; 'Rabu' -> ['Rabu', null] */
function pecah_hari_tanggal(string $teks): array
{
    $hari = '';
    foreach (NAMA_HARI as $h) if (stripos($teks, $h) === 0) { $hari = $h; break; }
    if (!preg_match('/(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{2,4})/', $teks, $m)) return [$hari, null];
    [$d, $b, $t] = [(int)$m[1], (int)$m[2], (int)$m[3]];
    if ($t < 100) $t += 2000;
    return [$hari, checkdate($b, $d, $t) ? sprintf('%04d-%02d-%02d', $t, $b, $d) : null];
}

/** Mengembalikan [nama_tamu, anggota_rombongan[], instansi, no_hp|null]. */
function pecah_identitas(string $teks): array
{
    $bg = array_values(array_filter(array_map('trim', explode('/', $teks)), fn($x) => $x !== ''));
    if (!$bg) return ['Tanpa nama', [], '', null];
    $hp = null;
    if (preg_match('/^(\+?62|0)8\d{7,11}$/', preg_replace('/[\s-]/', '', end($bg)))) $hp = normalisasi_hp(array_pop($bg));
    $nama_nama = $bg ? preg_replace('/\s*,?\s*dkk\.?\s*(\(\s*\d+\s*org\s*\))?\s*$/i', '', $bg[0]) : '';
    $daftar = array_values(array_filter(array_map('trim', explode(',', $nama_nama)), fn($x) => $x !== ''));
    return [$daftar[0] ?? 'Tanpa nama', array_slice($daftar, 1), implode(' / ', array_slice($bg, 1)), $hp];
}

function baca_excel(string $path): array
{
    $hasil = [];
    foreach (baca_lembar_xlsx($path) as $i => $r) {
        if ($i === 0 || !preg_match('/^\d+$/', $r[0])) continue;
        [$no, $hari_tgl, $identitas, $jenis, $kategori, $jumlah, $maksud, $hasil_saran] = $r;
        [$hari, $tanggal] = pecah_hari_tanggal($hari_tgl);
        [$nama, $romb, $instansi, $hp] = pecah_identitas($identitas);
        $jumlah = is_numeric($jumlah) ? max(1, (int)$jumlah) : 1 + count($romb);
        $hasil[] = ['no' => (int)$no, 'hari' => $hari, 'tanggal' => $tanggal, 'nama_tamu' => $nama, 'rombongan' => $romb,
            'instansi' => $instansi, 'no_hp' => $hp, 'jenis_tamu' => $jenis !== '' ? $jenis : 'Tidak tercatat',
            'kategori' => $kategori, 'jumlah_orang' => $jumlah, 'maksud' => $maksud, 'hasil' => $hasil_saran];
    }
    return $hasil;
}

/** Masukkan data buku lama dengan cara_catat 'impor_buku_lama'. Mengembalikan [baris, orang]. */
function impor_buku_lama(string $path): array
{
    if (nilai("SELECT 1 FROM kunjungan_tamu WHERE cara_catat = 'impor_buku_lama' LIMIT 1"))
        throw new RuntimeException('Data buku lama sudah pernah diimpor.');
    $keperluan = [];
    foreach (daftar_keperluan() as $k) $keperluan[$k['nama_keperluan']] = $k['keperluan_id'];
    $data = baca_excel($path);
    $pdo = db();
    $pdo->beginTransaction();
    $baris = $orang = 0;
    foreach ($data as $r) {
        $tamu_id = $r['no_hp'] ? nilai('SELECT tamu_id FROM tamu WHERE no_hp = ?', [$r['no_hp']]) : false;
        if (!$tamu_id) {
            q('INSERT INTO tamu (nama_tamu, instansi_hubungan, jenis_tamu, no_hp) VALUES (?, ?, ?, ?)',
                [mb_substr($r['nama_tamu'], 0, 100), mb_substr($r['instansi'] ?: 'Tidak tercatat', 0, 150), $r['jenis_tamu'], $r['no_hp']]);
            $tamu_id = $pdo->lastInsertId();
        }
        $romb = implode("\n", $r['rombongan']);
        if ($r['jumlah_orang'] > 1 + count($r['rombongan'])) $romb .= ($romb ? "\n" : '') . "dkk (total {$r['jumlah_orang']} orang)";
        q('INSERT INTO kunjungan_tamu (tamu_id, keperluan_id, tanggal, jam_datang, cara_catat, jumlah_orang, nama_rombongan,
             keterangan_keperluan, hasil_saran, hari_tertulis) VALUES (?, ?, ?, NULL, ?, ?, ?, ?, ?, ?)',
            [$tamu_id, $keperluan[$r['kategori']] ?? null, $r['tanggal'], 'impor_buku_lama', $r['jumlah_orang'], $romb,
                mb_substr($r['maksud'], 0, 255), $r['hasil'], $r['hari']]);
        $baris++;
        $orang += $r['jumlah_orang'];
    }
    $pdo->commit();
    return [$baris, $orang];
}

/** Isi kolom kelompok_kunjungan dari CSV (kunjungan_id,kelompok_kunjungan) hasil skema Scientific Method. */
function impor_label(string $path): int
{
    $f = fopen($path, 'r');
    $kepala = array_map(fn($x) => trim($x, "\xEF\xBB\xBF \t"), fgetcsv($f) ?: []);
    $ik = array_search('kunjungan_id', $kepala, true);
    $il = array_search('kelompok_kunjungan', $kepala, true);
    if ($ik === false || $il === false) throw new RuntimeException('Kolom CSV harus: kunjungan_id,kelompok_kunjungan');
    $n = 0;
    while (($b = fgetcsv($f)) !== false) {
        if (!isset($b[$ik]) || !is_numeric($b[$ik])) continue;
        $label = trim($b[$il] ?? '');
        if (!nilai('SELECT 1 FROM kunjungan_tamu WHERE kunjungan_id = ?', [(int)$b[$ik]])) continue;
        q('UPDATE kunjungan_tamu SET kelompok_kunjungan = ? WHERE kunjungan_id = ?',
            [$label !== '' ? mb_substr($label, 0, 50) : null, (int)$b[$ik]]);
        $n++;
    }
    fclose($f);
    return $n;
}
