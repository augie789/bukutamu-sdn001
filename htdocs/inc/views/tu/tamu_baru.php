<?php $judul = 'Isikan data tamu'; $layout = 'staf'; ?>
<div class="kepala-halaman">
  <div><h1>Isikan data tamu</h1><p>Untuk tamu yang tidak membawa HP. Tanggal dan jam datang terisi otomatis.</p></div>
</div>
<form method="post" class="kartu" style="max-width:760px" novalidate>
  <?= csrf_isian() ?>
  <?= form_tamu($isian, $kesalahan, $pihak, $keperluan, false, true) ?>
  <?= persetujuan($isian, $kesalahan) ?>
  <div class="grup-tombol">
    <button class="tombol" type="submit">Catat kedatangan</button>
    <a class="tombol garis" href="<?= url('/tu/') ?>">Batal</a>
  </div>
</form>
