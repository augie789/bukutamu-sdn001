<?php $judul = 'Ganti kata sandi'; $layout = 'staf'; ?>
<div class="kepala-halaman"><div><h1>Ganti kata sandi</h1></div></div>
<form method="post" class="kartu" style="max-width:440px">
  <?= csrf_isian() ?>
  <div class="isian"><label for="lama">Kata sandi lama</label><input type="password" id="lama" name="lama" required autocomplete="current-password"></div>
  <div class="isian"><label for="baru">Kata sandi baru</label><input type="password" id="baru" name="baru" required minlength="8" autocomplete="new-password"><div class="bantuan">Minimal 8 karakter.</div></div>
  <div class="isian"><label for="ulang">Ulangi kata sandi baru</label><input type="password" id="ulang" name="ulang" required autocomplete="new-password"></div>
  <button class="tombol" type="submit">Simpan</button>
</form>
