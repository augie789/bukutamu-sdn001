<?php include __DIR__ . '/_kepala.php'; ?>
<body>
<?= $pita ?>
<header class="kepala-publik">
  <div class="kepala-publik-isi">
    <a class="merek" href="<?= url('/') ?>">
      <span class="merek-ikon"><?= logo() ?></span>
      <span class="merek-teks"><b>Buku Tamu Digital</b><span><?= e(NAMA_SEKOLAH) ?><span class="kota">, Samarinda</span></span></span>
    </a>
    <a class="masuk" href="<?= url('/masuk') ?>">Petugas</a>
  </div>
</header>
<main class="isi-publik">
  <?= pesan_flash() ?>
  <?= $isi ?>
</main>
<footer class="kaki-publik"><?= e(NAMA_SEKOLAH) ?> · <?= e(ALAMAT_SEKOLAH) ?></footer>
<?php include __DIR__ . '/_kaki.php'; ?>
