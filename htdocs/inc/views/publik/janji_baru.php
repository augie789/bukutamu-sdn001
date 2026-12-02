<?php $judul = 'Buat janji temu'; ?>
<h1>Buat janji temu</h1>
<p class="redup">Isi data di bawah. Setelah pihak yang Anda tuju menyetujui, Anda akan mendapat QR konfirmasi untuk ditunjukkan di meja Tata Usaha.</p>

<form method="post" class="kartu" novalidate>
  <?= csrf_isian() ?>
  <?= form_tamu($isian, $kesalahan, $pihak, $keperluan) ?>
  <fieldset>
    <legend>Waktu</legend>
    <div class="isian <?= isset($kesalahan['waktu_janji']) ? 'salah' : '' ?>">
      <label for="waktu_janji">Tanggal dan jam kedatangan<span class="wajib">*</span></label>
      <input type="datetime-local" id="waktu_janji" name="waktu_janji" value="<?= e($waktu_teks) ?>" required step="900">
      <?php if (isset($kesalahan['waktu_janji'])): ?><div class="pesan-salah"><?= e($kesalahan['waktu_janji']) ?></div>
      <?php else: ?><div class="bantuan">Senin–Sabtu, <?= JAM_LAYANAN_MULAI ?>–<?= JAM_LAYANAN_SELESAI ?> WITA.</div><?php endif; ?>
    </div>
    <div class="isian <?= isset($kesalahan['email']) ? 'salah' : '' ?>">
      <label for="email">Surel <span class="redup kecil">(opsional)</span></label>
      <input type="email" id="email" name="email" value="<?= e($isian['email']) ?>" autocomplete="email" placeholder="nama@contoh.com">
      <?php if (isset($kesalahan['email'])): ?><div class="pesan-salah"><?= e($kesalahan['email']) ?></div>
      <?php else: ?><div class="bantuan">Untuk catatan kontak sekolah. Status janji dan QR dicek lewat menu "Cek janji".</div><?php endif; ?>
    </div>
  </fieldset>
  <?= persetujuan($isian, $kesalahan) ?>
  <button class="tombol lebar" type="submit">Ajukan janji temu</button>
</form>
