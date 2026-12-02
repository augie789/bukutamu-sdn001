<?php $judul = ($baru ? 'Tambah' : 'Ubah') . ' pengguna'; $layout = 'staf'; ?>
<div class="kepala-halaman"><div><h1><?= $baru ? 'Tambah pengguna' : e($p['nama']) ?></h1></div></div>
<form method="post" class="kartu" style="max-width:640px">
  <?= csrf_isian() ?>
  <div class="baris-isian">
    <div class="isian"><label for="nama">Nama lengkap<span class="wajib">*</span></label><input type="text" id="nama" name="nama" value="<?= e($p['nama']) ?>" required></div>
    <div class="isian"><label for="jabatan">Jabatan</label><input type="text" id="jabatan" name="jabatan" value="<?= e($p['jabatan']) ?>" placeholder="Mis. Wali kelas 3A"></div>
  </div>
  <div class="baris-isian">
    <div class="isian"><label for="username">Nama pengguna<span class="wajib">*</span></label><input type="text" id="username" name="username" value="<?= e($p['username']) ?>" autocapitalize="none" required></div>
    <div class="isian"><label for="peran">Peran<span class="wajib">*</span></label>
      <select id="peran" name="peran"><?php foreach (PERAN as $k => $v): ?><option value="<?= $k ?>" <?= $p['peran'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="baris-isian">
    <div class="isian"><label for="email">Surel</label><input type="email" id="email" name="email" value="<?= e($p['email']) ?>"><div class="bantuan">Kontak pengguna (pengiriman surel tidak aktif di hosting gratis).</div></div>
    <div class="isian"><label for="password"><?= $baru ? 'Kata sandi' : 'Kata sandi baru' ?><?= $baru ? '<span class="wajib">*</span>' : '' ?></label><input type="password" id="password" name="password" autocomplete="new-password" <?= $baru ? 'required' : '' ?> minlength="8"><div class="bantuan"><?= $baru ? 'Minimal 8 karakter.' : 'Kosongkan jika tidak diganti.' ?></div></div>
  </div>
  <div class="isian"><label class="centang"><input type="checkbox" name="bisa_dituju" value="1" <?= $p['bisa_dituju'] ? 'checked' : '' ?>> <span>Bisa dipilih tamu sebagai pihak yang dituju</span></label></div>
  <div class="isian"><label class="centang"><input type="checkbox" name="aktif" value="1" <?= $p['aktif'] ? 'checked' : '' ?>> <span>Akun aktif</span></label></div>
  <div class="grup-tombol"><button class="tombol" type="submit">Simpan</button><a class="tombol garis" href="<?= url('/tu/pengguna') ?>">Batal</a></div>
</form>
