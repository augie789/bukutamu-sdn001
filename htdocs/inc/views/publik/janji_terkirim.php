<?php $judul = 'Janji temu terkirim'; ?>
<div class="kartu tengah">
  <div class="ikon-bulat" style="margin:0 auto .8rem;width:54px;height:54px;border-radius:50%;background:var(--hijau-100);color:var(--hijau-700);display:grid;place-items:center"><?= ikon('centang', 28) ?></div>
  <h1>Janji temu terkirim</h1>
  <p>Permintaan Anda untuk bertemu <b><?= e($janji['pihak_nama']) ?></b><br>pada <b><?= fmt_waktu($janji['waktu_janji']) ?></b> sedang menunggu tanggapan.</p>
  <p class="redup kecil" style="margin-bottom:.4rem">Simpan kode janji Anda:</p>
  <div class="kode-besar"><?= e($janji['kode_janji']) ?></div>
  <p class="redup kecil" style="margin-top:1rem">Gunakan kode ini dan nomor HP Anda untuk mengecek status dan mendapatkan QR konfirmasi.</p>
  <a class="tombol" href="<?= e(url('/janji/cek', ['kode' => $janji['kode_janji']])) ?>">Cek status janji</a>
</div>
