<?php
/** Potongan tampilan yang dipakai ulang (pengganti _macros.html). */

const IKON = [
    'rumah' => 'M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z',
    'kalender' => 'M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zM16 2v4M8 2v4M3 10h18',
    'cari' => 'M4 11a7 7 0 1 0 14 0a7 7 0 1 0-14 0M21 21l-4.3-4.3',
    'qr' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3',
    'pindai' => 'M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M7 12h10',
    'pengguna' => 'M5 8a4 4 0 1 0 8 0a4 4 0 1 0-8 0M2 21v-1a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v1M16 3.5a4 4 0 0 1 0 7.5M22 21v-1a5 5 0 0 0-3.5-4.8',
    'grafik' => 'M3 3v18h18M7 16v-5M12 16V7M17 16v-3',
    'laporan' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M8 13h8M8 17h5',
    'buku' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5zM4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5',
    'plus' => 'M12 5v14M5 12h14',
    'daftar' => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01',
    'tag' => 'M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8zM7.5 7.5h.01',
    'keluar' => 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
    'centang' => 'M20 6 9 17l-5-5',
    'silang' => 'M18 6 6 18M6 6l12 12',
    'jam' => 'M2 12a10 10 0 1 0 20 0a10 10 0 1 0-20 0M12 6v6l4 2',
    'layar' => 'M4 3h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM8 21h8M12 17v4',
    'survei' => 'M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11',
    'lonceng' => 'M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.94 1.94 0 0 0 3.4 0',
    'menu' => 'M4 6h16M4 12h16M4 18h16',
    'pena' => 'M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z',
    'kunci' => 'M5 11h14a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2zM7 11V7a5 5 0 0 1 10 0v4',
    'cetak' => 'M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6z',
    'unduh' => 'M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3',
    'info' => 'M2 12a10 10 0 1 0 20 0a10 10 0 1 0-20 0M12 16v-4M12 8h.01',
];

function ikon(string $nama, int $ukuran = 18): string
{
    return '<svg width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . IKON[$nama] . '"/></svg>';
}

function logo(int $ukuran = 22): string
{
    return '<svg width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/><path d="M9 8l2 2 4-4"/></svg>';
}

function lencana(string $status): string
{
    return '<span class="lencana ' . e($status) . '">' . e(STATUS_JANJI[$status] ?? $status) . '</span>';
}

function hp(?string $no, $pihak_id): string
{
    if (!$no) return '–';
    if (boleh_lihat_hp($pihak_id)) return '<a href="tel:' . e($no) . '">' . e($no) . '</a>';
    return e(samarkan_hp($no));
}

function label_cara(string $c): string { return CARA_CATAT[$c] ?? $c; }

function isian_teks(string $nama, string $label, $nilai, array $kesalahan, string $jenis = 'text', bool $wajib = false, string $bantuan = '', string $attrs = ''): string
{
    $h = '<div class="isian ' . (isset($kesalahan[$nama]) ? 'salah' : '') . '">';
    $h .= '<label for="' . $nama . '">' . e($label) . ($wajib ? '<span class="wajib">*</span>' : '') . '</label>';
    $h .= '<input type="' . $jenis . '" id="' . $nama . '" name="' . $nama . '" value="' . e($nilai) . '" ' . ($wajib ? 'required' : '') . ' ' . $attrs . '>';
    if (isset($kesalahan[$nama])) $h .= '<div class="pesan-salah">' . e($kesalahan[$nama]) . '</div>';
    elseif ($bantuan) $h .= '<div class="bantuan">' . e($bantuan) . '</div>';
    return $h . '</div>';
}

/** $pilihan: [[nilai, teks], ...] */
function isian_pilih(string $nama, string $label, array $pilihan, $terpilih, array $kesalahan, bool $wajib = false, string $kosong = 'Pilih…', string $bantuan = ''): string
{
    $h = '<div class="isian ' . (isset($kesalahan[$nama]) ? 'salah' : '') . '">';
    $h .= '<label for="' . $nama . '">' . e($label) . ($wajib ? '<span class="wajib">*</span>' : '') . '</label>';
    $h .= '<select id="' . $nama . '" name="' . $nama . '" ' . ($wajib ? 'required' : '') . '><option value="">' . e($kosong) . '</option>';
    foreach ($pilihan as [$v, $t]) {
        $sel = ($terpilih !== null && $terpilih !== '' && (string)$v === (string)$terpilih) ? 'selected' : '';
        $h .= '<option value="' . e($v) . '" ' . $sel . '>' . e($t) . '</option>';
    }
    $h .= '</select>';
    if (isset($kesalahan[$nama])) $h .= '<div class="pesan-salah">' . e($kesalahan[$nama]) . '</div>';
    elseif ($bantuan) $h .= '<div class="bantuan">' . e($bantuan) . '</div>';
    return $h . '</div>';
}

/** Isian buku tamu digital (Tabel 1.3.2) — dipakai di janji temu, buku tamu mandiri, dan isian petugas. */
function form_tamu(array $isian, array $kesalahan, array $pihak, array $keperluan, bool $wajib_hp = true, bool $isi_otomatis = false): string
{
    $jml = $isian['jumlah_orang'] ?: 1;
    ob_start(); ?>
<fieldset>
  <legend>Identitas tamu</legend>
  <div class="isian <?= isset($kesalahan['no_hp']) ? 'salah' : '' ?>">
    <label for="no_hp">Nomor HP<?= $wajib_hp ? '<span class="wajib">*</span>' : '' ?></label>
    <input type="tel" id="no_hp" name="no_hp" value="<?= e($isian['no_hp']) ?>" inputmode="numeric" autocomplete="tel"
           placeholder="08xxxxxxxxxx" <?= $wajib_hp ? 'required' : '' ?> <?= $isi_otomatis ? 'data-isi-otomatis="' . e(url('/api/tamu-dikenal')) . '"' : '' ?>>
    <?php if (isset($kesalahan['no_hp'])): ?><div class="pesan-salah"><?= e($kesalahan['no_hp']) ?></div>
    <?php else: ?><div class="bantuan"><?= $wajib_hp ? 'Hanya dilihat petugas TU dan pihak yang Anda tuju.' : 'Kosongkan jika tamu tidak memiliki HP.' ?></div><?php endif; ?>
    <div class="isi-otomatis" id="info-otomatis">Selamat datang kembali! Data Anda terisi otomatis, silakan periksa.</div>
  </div>
  <?= isian_teks('nama_tamu', 'Nama tamu', $isian['nama_tamu'], $kesalahan, 'text', true, '', 'autocomplete="name" maxlength="100"') ?>
  <div class="baris-isian">
    <?= isian_teks('instansi_hubungan', 'Instansi / hubungan dengan siswa', $isian['instansi_hubungan'], $kesalahan, 'text', true,
        'Mis. Puskesmas Rapak Dalam, atau Orang tua siswa kelas 3A', 'maxlength="150"') ?>
    <?= isian_pilih('jenis_tamu', 'Jenis tamu', array_map(fn($j) => [$j, $j], JENIS_TAMU), $isian['jenis_tamu'], $kesalahan, true) ?>
  </div>
</fieldset>
<fieldset>
  <legend>Kunjungan</legend>
  <?= isian_pilih('pengguna_id', 'Pihak yang dituju', array_map(fn($p) => [$p['pengguna_id'], label_pengguna($p)], $pihak),
      $isian['pengguna_id'], $kesalahan, true, 'Pilih guru / tenaga kependidikan…') ?>
  <div class="baris-isian">
    <?= isian_pilih('keperluan_id', 'Keperluan', array_map(fn($k) => [$k['keperluan_id'], $k['nama_keperluan']], $keperluan),
        $isian['keperluan_id'], $kesalahan, true) ?>
    <?= isian_teks('jumlah_orang', 'Jumlah orang', $jml, $kesalahan, 'number', true, 'Termasuk Anda sendiri', 'min="1" max="50"') ?>
  </div>
  <?= isian_teks('keterangan_keperluan', 'Keterangan singkat', $isian['keterangan_keperluan'], $kesalahan, 'text', false, '',
      'maxlength="255" placeholder="Mis. konsultasi perkembangan anak"') ?>
  <div class="isian" id="isian-rombongan" <?= $jml <= 1 ? 'hidden' : '' ?>>
    <label for="nama_rombongan">Nama anggota rombongan <span class="redup kecil">(opsional)</span></label>
    <textarea id="nama_rombongan" name="nama_rombongan" placeholder="Satu nama per baris"><?= e($isian['nama_rombongan']) ?></textarea>
  </div>
</fieldset>
<?php
    return ob_get_clean();
}

function persetujuan(array $isian, array $kesalahan): string
{
    return '<div class="isian ' . (isset($kesalahan['persetujuan']) ? 'salah' : '') . '">'
        . '<label class="centang"><input type="checkbox" name="persetujuan" value="1" ' . ($isian['persetujuan'] ? 'checked' : '') . ' required>'
        . '<span>Saya menyatakan data yang saya isi benar dan bersedia data ini disimpan oleh sekolah untuk keperluan pencatatan kunjungan.</span></label>'
        . (isset($kesalahan['persetujuan']) ? '<div class="pesan-salah">' . e($kesalahan['persetujuan']) . '</div>' : '') . '</div>';
}

function navigasi_halaman(array $hal, string $path, array $args = []): string
{
    if ($hal['pages'] <= 1) return '';
    $args = array_filter($args, fn($v) => $v !== '' && $v !== null);
    $h = '<nav class="halaman-nav">';
    if ($hal['page'] > 1) $h .= '<a class="tombol garis kecil" href="' . e(url($path, ['hal' => $hal['page'] - 1] + $args)) . '">‹ Sebelumnya</a>';
    $h .= '<span class="redup">Halaman ' . $hal['page'] . ' dari ' . $hal['pages'] . ' · ' . $hal['total'] . ' data</span>';
    if ($hal['page'] < $hal['pages']) $h .= '<a class="tombol garis kecil" href="' . e(url($path, ['hal' => $hal['page'] + 1] + $args)) . '">Berikutnya ›</a>';
    return $h . '</nav>';
}

function pesan_flash(): string
{
    $h = '';
    foreach (ambil_flash() as [$k, $p]) {
        $k = in_array($k, ['sukses', 'galat', 'info', 'peringatan'], true) ? $k : 'info';
        $h .= '<div class="pesan ' . $k . '" role="status">' . e($p) . '</div>';
    }
    return $h;
}

/** Elemen QR yang digambar di peramban (static/vendor/qrcode.js). */
function kotak_qr(string $data, string $id = 'qr', string $kelas = 'qr-kotak'): string
{
    return '<div class="' . $kelas . '" id="' . $id . '" data-qr="' . e($data) . '"></div>';
}

function angka_ribuan(int $n): string { return number_format($n, 0, ',', '.'); }

/** Pembuka form GET yang tetap jalan saat URL_RAPI = false. */
function form_get(string $path, string $attrs = ''): string
{
    if (URL_RAPI) return '<form method="get" action="' . e(url($path)) . '" ' . $attrs . '>';
    return '<form method="get" action="' . e(dasar_path() . '/index.php') . '" ' . $attrs . '><input type="hidden" name="r" value="' . e($path) . '">';
}
