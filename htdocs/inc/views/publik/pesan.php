<?php
$warna = ['galat' => ['var(--merah-100)', 'var(--merah)', 'silang'], 'sukses' => ['var(--hijau-100)', 'var(--hijau-700)', 'centang']][$jenis]
    ?? ['var(--biru-100)', 'var(--biru)', 'info'];
?>
<div class="kartu tengah" style="padding:2rem 1.5rem">
  <div style="margin:0 auto .9rem;width:54px;height:54px;border-radius:50%;background:<?= $warna[0] ?>;color:<?= $warna[1] ?>;display:grid;place-items:center"><?= ikon($warna[2], 26) ?></div>
  <h1><?= e($judul) ?></h1>
  <p style="max-width:30rem;margin:0 auto 1.25rem"><?= e($pesan) ?></p>
  <a class="tombol garis" href="<?= url('/') ?>">Ke halaman utama</a>
</div>
