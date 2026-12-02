<?php $judul = 'Masuk'; $layout = 'polos'; ?>
<div class="layar-masuk">
  <div class="kotak-masuk">
    <a class="merek" href="<?= url('/') ?>">
      <span class="merek-ikon"><?= logo() ?></span>
      <span class="merek-teks"><b>Buku Tamu Digital</b><span><?= e(NAMA_SEKOLAH) ?></span></span>
    </a>
    <form method="post" class="kartu" style="padding:1.6rem">
      <?= csrf_isian() ?>
      <h1 style="font-size:1.35rem">Masuk petugas</h1>
      <p class="redup kecil">Untuk petugas Tata Usaha, guru, tenaga kependidikan, dan kepala sekolah.</p>
      <?= pesan_flash() ?>
      <div class="isian">
        <label for="username">Nama pengguna</label>
        <input type="text" id="username" name="username" autocomplete="username" autocapitalize="none" required autofocus>
      </div>
      <div class="isian">
        <label for="password">Kata sandi</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
      </div>
      <div class="isian"><label class="centang"><input type="checkbox" name="ingat" value="1"> <span>Ingat saya di perangkat ini</span></label></div>
      <button class="tombol lebar" type="submit">Masuk</button>
    </form>
    <p class="tengah kecil"><a href="<?= url('/') ?>">← Halaman tamu</a></p>
  </div>
</div>
