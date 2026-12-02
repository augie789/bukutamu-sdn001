<?php $judul = 'Layar QR buku tamu'; $layout = 'polos'; ?>
<div class="layar">
  <a class="tutup" href="<?= url('/tu/') ?>">✕ Tutup layar</a>
  <div>
    <p style="opacity:.7;font-weight:600;margin-bottom:.4rem"><?= e(NAMA_SEKOLAH) ?></p>
    <h1>Selamat datang!<br>Silakan isi buku tamu.</h1>
    <p class="sub">Tanpa aplikasi, cukup kamera HP Anda.</p>
    <ol class="langkah">
      <li>Buka kamera HP, arahkan ke QR di samping.</li>
      <li>Ketuk tautan yang muncul.</li>
      <li>Isi data kunjungan, lalu kirim.</li>
    </ol>
    <p class="jam-besar">Tidak membawa HP? Sampaikan ke petugas Tata Usaha.</p>
  </div>
  <div class="layar-qr">
    <div class="gambar" id="gambar-qr"><div style="padding:6rem 0;color:var(--abu-500)">Memuat QR…</div></div>
    <div class="info" id="info-qr">&nbsp;</div>
    <div class="batang-sisa"><i id="batang" style="width:100%"></i></div>
  </div>
</div>
<?php ob_start(); ?>
<script>
(function () {
  var periodeAktif = null, sisa = 0, total = <?= PERIODE_QR_LAYAR_MENIT * 60 ?>;
  var gambar = document.getElementById("gambar-qr"), info = document.getElementById("info-qr"), batang = document.getElementById("batang");

  function muat() {
    fetch(<?= json_encode(url('/tu/api/qr-layar')) ?>, { credentials: "same-origin" })
      .then(function (r) { if (r.status !== 200) throw new Error(r.status); return r.json(); })
      .then(function (d) {
        if (!d.aktif) {
          periodeAktif = null;
          gambar.innerHTML = '<div style="padding:6rem 1rem;font-weight:700;color:var(--abu-700)">Di luar jam layanan<br><span style="font-weight:400"><?= JAM_LAYANAN_MULAI ?>–<?= JAM_LAYANAN_SELESAI ?> WITA</span></div>';
          info.textContent = ""; sisa = 60; return;
        }
        if (d.periode !== periodeAktif) { gambar.innerHTML = buatSvgQr(d.url, 12); periodeAktif = d.periode; }
        sisa = d.sisa;
      })
      .catch(function () { info.textContent = "Koneksi terputus, mencoba lagi…"; sisa = 5; });
  }
  setInterval(function () {
    sisa -= 1;
    if (periodeAktif !== null) {
      var m = Math.floor(Math.max(sisa, 0) / 60), s = Math.max(sisa, 0) % 60;
      info.textContent = "QR berganti dalam " + m + ":" + (s < 10 ? "0" : "") + s;
      batang.style.width = Math.max(0, 100 * sisa / total) + "%";
    }
    if (sisa <= 0) muat();
  }, 1000);
  muat();
})();
</script>
<?php $skrip = ob_get_clean(); ?>
