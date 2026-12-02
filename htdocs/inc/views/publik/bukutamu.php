<?php $judul = 'Isi buku tamu';
$pita = '<div class="pita-waktu" data-saat-habis>Kirim isian dalam <span class="hitung-mundur" data-hitung-mundur="' . (int)$sisa_detik . '"></span></div>'; ?>
<h1>Buku tamu</h1>
<p class="redup">Selamat datang! Isi data berikut. Tanggal dan jam kedatangan tercatat otomatis.</p>
<form method="post" class="kartu" novalidate>
  <?= csrf_isian() ?>
  <?= form_tamu($isian, $kesalahan, $pihak, $keperluan, true, true) ?>
  <?= persetujuan($isian, $kesalahan) ?>
  <button class="tombol lebar" type="submit">Kirim buku tamu</button>
</form>
