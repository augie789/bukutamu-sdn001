<?php $judul = 'Cek janji temu'; ?>
<h1>Cek janji temu</h1>

<?php if (!$janji): ?>
<p class="redup">Masukkan kode janji dan nomor HP yang Anda pakai saat membuat janji.</p>
<form method="post" action="<?= url('/janji/cek') ?>" class="kartu">
  <?= csrf_isian() ?>
  <div class="baris-isian">
    <div class="isian">
      <label for="kode">Kode janji<span class="wajib">*</span></label>
      <input type="text" id="kode" name="kode" value="<?= e($kode) ?>" placeholder="JT-XXXXXX" required autocapitalize="characters" style="text-transform:uppercase">
    </div>
    <div class="isian">
      <label for="no_hp">Nomor HP<span class="wajib">*</span></label>
      <input type="tel" id="no_hp" name="no_hp" value="<?= e($no_hp) ?>" inputmode="numeric" placeholder="08xxxxxxxxxx" required>
    </div>
  </div>
  <button class="tombol lebar" type="submit">Cek status</button>
</form>
<?php else: $st = $janji['status_janji']; ?>
<div class="kartu">
  <div class="kartu-kepala">
    <div><span class="redup kecil">Kode janji</span><h2 style="margin:0"><?= e($janji['kode_janji']) ?></h2></div>
    <?= lencana($st) ?>
  </div>
  <dl class="ringkas-janji">
    <dt>Nama</dt><dd><?= e($janji['nama_tamu']) ?></dd>
    <dt>Bertemu</dt><dd><?= e(label_pengguna($janji, 'pihak_')) ?></dd>
    <dt>Waktu</dt><dd><?= fmt_waktu($janji['waktu_janji']) ?> WITA</dd>
    <dt>Keperluan</dt><dd><?= e($janji['nama_keperluan']) ?><?= $janji['keterangan_keperluan'] ? ' — ' . e($janji['keterangan_keperluan']) : '' ?></dd>
    <dt>Jumlah orang</dt><dd><?= (int)$janji['jumlah_orang'] ?></dd>
    <?php if ($janji['catatan_tanggapan']): ?><dt>Catatan</dt><dd><?= e($janji['catatan_tanggapan']) ?></dd><?php endif; ?>
  </dl>
</div>

<?php if ($qr): ?>
<div class="kartu tengah">
  <h2>QR konfirmasi</h2>
  <?php if ($st === 'dijadwalkan_ulang'): ?><div class="pesan peringatan" style="text-align:left">Janji Anda dijadwalkan ulang. QR ini berlaku untuk waktu baru di atas.</div><?php endif; ?>
  <?= kotak_qr($qr, 'qr-janji') ?>
  <p class="kecil" style="margin-top:.8rem">Tunjukkan QR ini di meja Tata Usaha saat datang.<br>
    <span class="redup">Berlaku <?= fmt_jam($janji['berlaku_mulai']) ?>–<?= fmt_jam($janji['berlaku_sampai']) ?> WITA pada <?= fmt_tanggal($janji['waktu_janji']) ?>. Hanya dapat dipakai sekali.</span></p>
  <button class="tombol garis" type="button" id="unduh-qr"><?= ikon('unduh') ?> Simpan gambar QR</button>
</div>
<?php elseif ($st === 'diajukan'): ?>
<div class="pesan info">Janji Anda sedang menunggu tanggapan <?= e($janji['pihak_nama']) ?>. Silakan cek kembali nanti.</div>
<?php elseif ($st === 'hadir'): ?>
<div class="pesan sukses">Kedatangan Anda sudah tercatat pada <?= fmt_waktu($janji['dipakai_pada']) ?>. Terima kasih.</div>
<?php elseif ($st === 'ditolak'): ?>
<div class="pesan galat">Mohon maaf, janji ini tidak dapat dipenuhi. Anda bisa mengajukan janji baru di waktu lain.</div>
<?php elseif ($st === 'tidak_hadir'): ?>
<div class="pesan peringatan">Masa berlaku janji ini sudah lewat. Silakan buat janji baru.</div>
<?php endif; ?>

<?php if (in_array($st, ['diajukan', 'disetujui'], true)): ?>
<form method="post" action="<?= url('/janji/batal') ?>" class="tengah" style="margin-top:.5rem">
  <?= csrf_isian() ?>
  <input type="hidden" name="kode" value="<?= e($janji['kode_janji']) ?>">
  <input type="hidden" name="no_hp" value="<?= e($no_hp) ?>">
  <button class="tombol bahaya-garis kecil" type="submit" data-konfirmasi="Batalkan janji temu ini?">Batalkan janji</button>
</form>
<?php endif; ?>
<p class="tengah" style="margin-top:1.5rem"><a href="<?= url('/janji/cek') ?>">Cek janji lain</a> · <a href="<?= url('/janji/baru') ?>">Buat janji baru</a></p>
<?php endif; ?>
<?php ob_start(); ?>
<script>
(function () {
  var b = document.getElementById("unduh-qr");
  if (!b) return;
  b.addEventListener("click", function () {
    var svg = document.querySelector("#qr-janji svg");
    var data = new XMLSerializer().serializeToString(svg);
    var img = new Image();
    img.onload = function () {
      var c = document.createElement("canvas"); c.width = 600; c.height = 600;
      var x = c.getContext("2d"); x.fillStyle = "#fff"; x.fillRect(0, 0, 600, 600); x.drawImage(img, 0, 0, 600, 600);
      var a = document.createElement("a"); a.download = "QR-<?= e($janji['kode_janji'] ?? '') ?>.png"; a.href = c.toDataURL("image/png"); a.click();
    };
    img.src = "data:image/svg+xml;base64," + btoa(unescape(encodeURIComponent(data)));
  });
})();
</script>
<?php $skrip = ob_get_clean(); ?>
