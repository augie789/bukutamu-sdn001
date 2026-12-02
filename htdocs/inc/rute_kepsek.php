<?php
/** Dashboard kunjungan, laporan bulanan, dan hasil SUS (kepala sekolah & tata usaha). */

function pimpinan(): array { return wajib_peran('kepala_sekolah', 'tata_usaha'); }

/** Hitung kemunculan, urut terbanyak (seri: urutan kemunculan pertama). */
function hitung(array $xs): array
{
    $c = [];
    foreach ($xs as $x) { $x = (string)$x; $c[$x] = ($c[$x] ?? 0) + 1; }
    arsort($c); // stabil di PHP 8
    return $c;
}

function urut_tetap(array $c, array $urutan): array
{
    $h = [];
    foreach ($urutan as $u) $h[$u] = $c[$u] ?? 0;
    foreach ($c as $k => $n) if (!array_key_exists($k, $h)) $h[$k] = $n;
    return $h;
}

function ke_grafik(array $c): array { return ['label' => array_map('strval', array_keys($c)), 'nilai' => array_values($c)]; }

function r_kepsek_dashboard(): void
{
    pimpinan();
    $semua = semua(SQL_KUNJUNGAN);
    $tahun_ada = array_values(array_unique(array_map(fn($k) => (int)substr($k['tanggal'], 0, 4), array_filter($semua, fn($k) => $k['tanggal']))));
    rsort($tahun_ada);
    $tahun = (string)($_GET['tahun'] ?? 'semua');
    $data = array_values(array_filter($semua, fn($k) => $tahun === 'semua' || ($k['tanggal'] && substr($k['tanggal'], 0, 4) === $tahun)));

    $hari = hari_ini();
    $bulan_ini = array_filter($semua, fn($k) => $k['tanggal'] && substr($k['tanggal'], 0, 7) === substr($hari, 0, 7));

    if ($tahun === 'semua') {
        $c = hitung(array_map(fn($k) => substr($k['tanggal'], 0, 4), array_filter($data, fn($k) => $k['tanggal'])));
        ksort($c);
        $tren = ['judul' => 'Kunjungan per tahun'] + ke_grafik($c);
    } else {
        $c = hitung(array_map(fn($k) => (int)substr($k['tanggal'], 5, 2), array_filter($data, fn($k) => $k['tanggal'])));
        $tren = ['judul' => "Kunjungan per bulan ($tahun)", 'label' => [], 'nilai' => []];
        for ($m = 1; $m <= 12; $m++) { $tren['label'][] = mb_substr(NAMA_BULAN[$m], 0, 3); $tren['nilai'][] = $c[(string)$m] ?? 0; }
    }

    $jam_c = hitung(array_map(fn($k) => (int)substr($k['jam_datang'], 0, 2), array_filter($data, fn($k) => $k['jam_datang'])));
    $jam_ada = array_map('intval', array_keys($jam_c));
    $jam = [];
    for ($j = min(array_merge([7], $jam_ada)); $j <= max(array_merge([15], $jam_ada)); $j++) $jam[sprintf('%02d.00', $j)] = $jam_c[(string)$j] ?? 0;

    $nama_hari = fn($k) => $k['tanggal'] ? NAMA_HARI[(int)date('N', strtotime($k['tanggal'])) - 1] : ($k['hari_tertulis'] ?: 'Tidak tercatat');
    $jenis = array_filter(urut_tetap(hitung(array_column($data, 'jenis_tamu')), array_merge(JENIS_TAMU, ['Tidak tercatat'])));
    $cara = [];
    foreach (hitung(array_column($data, 'cara_catat')) as $k => $n) $cara[CARA_CATAT[$k] ?? $k] = $n;

    $grafik = [
        'tren' => $tren,
        'hari' => ke_grafik(urut_tetap(hitung(array_map($nama_hari, $data)), array_slice(NAMA_HARI, 0, 6))),
        'jam' => ke_grafik($jam),
        'jenis' => ke_grafik($jenis),
        'keperluan' => ke_grafik(hitung(array_map(fn($k) => $k['nama_keperluan'] ?? 'Tidak tercatat', $data))),
        'cara' => ke_grafik($cara),
        'kelompok' => ke_grafik(hitung(array_filter(array_column($data, 'kelompok_kunjungan')))),
    ];
    $n = count($data);
    $ringkas = [
        'kunjungan' => $n,
        'orang' => array_sum(array_column($data, 'jumlah_orang')),
        'rombongan' => $n ? (int)round(100 * count(array_filter($data, fn($k) => $k['jumlah_orang'] > 1)) / $n) : 0,
        'bulan_ini' => count($bulan_ini),
        'menunggu' => (int)nilai("SELECT COUNT(*) FROM janji_temu WHERE status_janji = 'diajukan'"),
        'dengan_jam' => count(array_filter($data, fn($k) => $k['jam_datang'])),
        'nama_bulan' => NAMA_BULAN[(int)date('n')] . ' ' . date('Y'),
    ];
    $tamu_hari_ini = array_values(array_filter($semua, fn($k) => $k['tanggal'] === $hari));
    usort($tamu_hari_ini, fn($a, $b) => strcmp((string)$b['jam_datang'], (string)$a['jam_datang']));
    render('kepsek/dashboard', compact('grafik', 'ringkas', 'tahun', 'tahun_ada', 'tamu_hari_ini'));
}

function r_kepsek_laporan(): void
{
    pimpinan();
    $bulan = (string)($_GET['bulan'] ?? '') ?: date('Y-m');
    [$awal, $akhir] = rentang_bulan($bulan);
    if (!$awal) { $bulan = date('Y-m'); [$awal, $akhir] = rentang_bulan($bulan); }
    $data = semua(SQL_KUNJUNGAN . ' WHERE k.tanggal >= ? AND k.tanggal < ? ORDER BY k.tanggal, k.jam_datang', [$awal, $akhir]);
    $cara = [];
    foreach (hitung(array_column($data, 'cara_catat')) as $k => $n) $cara[CARA_CATAT[$k] ?? $k] = $n;
    $rekap = [
        'jenis' => hitung(array_column($data, 'jenis_tamu')),
        'keperluan' => hitung(array_map(fn($k) => $k['nama_keperluan'] ?? 'Tidak tercatat', $data)),
        'cara' => $cara,
    ];
    $janji = semua('SELECT status_janji FROM janji_temu WHERE waktu_janji >= ? AND waktu_janji < ?', ["$awal 00:00:00", "$akhir 00:00:00"]);
    $rekap_janji = hitung(array_map(fn($j) => STATUS_JANJI[$j['status_janji']] ?? $j['status_janji'], $janji));
    $judul_bulan = NAMA_BULAN[(int)substr($awal, 5, 2)] . ' ' . substr($awal, 0, 4);
    $total_orang = array_sum(array_column($data, 'jumlah_orang'));
    render('kepsek/laporan', compact('data', 'rekap', 'rekap_janji', 'bulan', 'judul_bulan', 'total_orang'));
}

function r_kepsek_sus_hasil(): void
{
    pimpinan();
    render('kepsek/sus_hasil', ['r' => sus_rekap()]);
}
