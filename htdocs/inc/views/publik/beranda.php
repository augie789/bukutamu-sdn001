<?php $judul = 'Selamat datang'; ?>
<section class="pahlawan">
  <h1>Selamat datang di <?= e(NAMA_SEKOLAH) ?></h1>
  <p>Buat janji temu dengan guru sebelum datang, atau isi buku tamu langsung dari HP Anda saat tiba di sekolah. Tidak perlu memasang aplikasi.</p>
</section>

<div class="pilihan">
  <a href="<?= url('/janji/baru') ?>">
    <span class="ikon-bulat"><?= ikon('kalender', 22) ?></span>
    <b>Buat janji temu</b>
    <span>Pilih guru yang ingin ditemui, tanggal, dan jam kedatangan.</span>
  </a>
  <a href="<?= url('/janji/cek') ?>">
    <span class="ikon-bulat"><?= ikon('qr', 22) ?></span>
    <b>Cek janji &amp; QR konfirmasi</b>
    <span>Lihat status janji dan QR yang ditunjukkan saat datang.</span>
  </a>
</div>

<div class="kartu" style="margin-top:1.25rem">
  <h2>Datang tanpa janji?</h2>
  <ol class="langkah">
    <li>Datangi meja Tata Usaha.</li>
    <li>Pindai QR yang tampil di layar dengan kamera HP Anda.</li>
    <li>Isi buku tamu. Pihak yang Anda tuju langsung diberi tahu.</li>
  </ol>
  <p class="redup kecil" style="margin:.9rem 0 0">Tidak membawa HP? Petugas Tata Usaha akan mengisikan data Anda.</p>
</div>

<div class="kartu datar">
  <h3>Jam layanan</h3>
  <p style="margin:0">Senin–Sabtu, pukul <?= JAM_LAYANAN_MULAI ?>–<?= JAM_LAYANAN_SELESAI ?> WITA.</p>
</div>
