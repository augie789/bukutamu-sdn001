<?php
$u = pengguna();
$peran = $u['peran'];
$jalur_ini = $GLOBALS['jalur'] ?? '';
$tautan = function (string $path, string $label, string $nama_ikon) use ($jalur_ini) {
    $aktif = rtrim($jalur_ini, '/') === rtrim($path, '/') ? 'aktif' : '';
    return '<a href="' . e(url($path)) . '" class="' . $aktif . '">' . ikon($nama_ikon) . '<span>' . e($label) . '</span></a>';
};
include __DIR__ . '/_kepala.php'; ?>
<body>
<div class="staf">
  <aside class="sisi" id="sisi">
    <a class="merek" href="<?= url('/') ?>">
      <span class="merek-ikon"><?= logo() ?></span>
      <span class="merek-teks"><b>Buku Tamu Digital</b><span><?= e(NAMA_SEKOLAH) ?></span></span>
    </a>
    <nav>
      <?php if ($peran === 'tata_usaha'): ?>
        <div class="judul-nav">Meja Tata Usaha</div>
        <?= $tautan('/tu/', 'Tamu hari ini', 'rumah') ?>
        <?= $tautan('/tu/layar', 'Layar QR buku tamu', 'layar') ?>
        <?= $tautan('/tu/pindai', 'Pindai QR janji temu', 'pindai') ?>
        <?= $tautan('/tu/tamu-baru', 'Isikan data tamu', 'plus') ?>
        <div class="judul-nav">Data</div>
        <?= $tautan('/tu/kunjungan', 'Data kunjungan', 'buku') ?>
        <?= $tautan('/tu/janji', 'Semua janji temu', 'kalender') ?>
      <?php endif; ?>
      <?php if ($u['bisa_dituju']): ?>
        <?php if ($peran !== 'tata_usaha'): ?><div class="judul-nav">Janji temu</div><?php endif; ?>
        <?= $tautan('/guru/', 'Janji temu saya', 'lonceng') ?>
      <?php endif; ?>
      <?php if (in_array($peran, ['tata_usaha', 'kepala_sekolah'], true)): ?>
        <div class="judul-nav">Rekap</div>
        <?= $tautan('/dashboard', 'Dashboard', 'grafik') ?>
        <?= $tautan('/laporan', 'Laporan bulanan', 'laporan') ?>
        <?= $tautan('/sus/hasil', 'Hasil SUS', 'survei') ?>
      <?php endif; ?>
      <?php if ($peran === 'tata_usaha'): ?>
        <div class="judul-nav">Pengaturan</div>
        <?= $tautan('/tu/pengguna', 'Pengguna', 'pengguna') ?>
        <?= $tautan('/tu/keperluan', 'Keperluan', 'tag') ?>
        <?= $tautan('/tu/impor', 'Impor buku lama', 'unduh') ?>
      <?php endif; ?>
    </nav>
    <div class="akun">
      <b><?= e($u['nama']) ?></b>
      <span class="redup kecil" style="opacity:.7"><?= e(PERAN[$peran] ?? $peran) ?></span>
      <div style="margin-top:.5rem">
        <a href="<?= url('/akun/sandi') ?>">Ganti sandi</a>
        <a href="<?= url('/keluar') ?>">Keluar</a>
      </div>
    </div>
  </aside>
  <main class="utama">
    <button class="tombol-menu" type="button" onclick="document.getElementById('sisi').classList.toggle('buka')"><?= ikon('menu') ?> Menu</button>
    <?= pesan_flash() ?>
    <?= $isi ?>
  </main>
</div>
<div class="wadah-toast" id="wadah-toast" aria-live="polite"></div>
<?php include __DIR__ . '/_kaki.php'; ?>
