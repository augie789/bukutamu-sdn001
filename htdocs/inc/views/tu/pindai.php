<?php $judul = 'Pindai QR janji temu'; $layout = 'staf'; ?>
<div class="kepala-halaman">
  <div><h1>Pindai QR janji temu</h1><p>Arahkan QR konfirmasi dari HP tamu ke kamera. Jam datang tercatat otomatis.</p></div>
</div>

<div class="pemindai">
  <section class="kartu">
    <div id="kamera"></div>
    <div class="grup-tombol" style="margin-top:.8rem">
      <button class="tombol" type="button" id="mulai"><?= ikon('pindai') ?> Nyalakan kamera</button>
      <button class="tombol garis" type="button" id="berhenti" hidden>Matikan kamera</button>
    </div>
    <form id="manual" style="margin-top:1rem" autocomplete="off">
      <label class="label" for="token">Atau masukkan isi QR / gunakan alat pemindai USB</label>
      <div class="grup-tombol" style="flex-wrap:nowrap">
        <input type="text" id="token" placeholder="Isi QR konfirmasi" style="flex:1">
        <button class="tombol garis" type="submit">Periksa</button>
      </div>
    </form>
    <p class="redup kecil" style="margin:.8rem 0 0">Kamera memerlukan alamat <b>https://</b>. Aktifkan SSL gratis di panel InfinityFree, lalu buka situs dengan https://.</p>
  </section>

  <section>
    <div class="hasil-pindai" id="hasil">
      <div class="judul-hasil redup"><?= ikon('qr', 24) ?> Menunggu QR…</div>
      <p class="redup">Hasil pemeriksaan QR akan tampil di sini.</p>
    </div>
    <div class="kartu" style="margin-top:1rem">
      <div class="kartu-kepala"><h3>Riwayat pemindaian</h3><span class="redup kecil">termasuk yang ditolak</span></div>
      <?php if ($log): ?>
      <div class="bungkus-tabel">
        <table class="tabel" id="tabel-log">
          <thead><tr><th>Waktu</th><th>Hasil</th><th>Kode</th><th>Keterangan</th></tr></thead>
          <tbody>
          <?php foreach ($log as $l): ?>
            <tr><td class="angka"><?= e(substr($l['waktu'], 11, 5)) ?><span class="sub"><?= e(substr($l['waktu'], 0, 10)) ?></span></td>
              <td><span class="lencana <?= $l['hasil'] === 'DITERIMA' ? 'hadir' : 'ditolak' ?>"><?= e(ucfirst(strtolower($l['hasil']))) ?></span></td>
              <td><code><?= e($l['kode']) ?></code></td><td><?= e($l['alasan']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?><div class="kosong">Belum ada pemindaian.</div><?php endif; ?>
    </div>
  </section>
</div>
<?php ob_start(); ?>
<script src="<?= aset('vendor/html5-qrcode.min.js') ?>"></script>
<script>window.Html5Qrcode || document.write('<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"><\/script>')</script>
<script>
(function () {
  var hasil = document.getElementById("hasil"), sibuk = false, terakhir = "", waktuTerakhir = 0, pemindai = null;
  var tMulai = document.getElementById("mulai"), tBerhenti = document.getElementById("berhenti");

  function esc(s) { var d = document.createElement("div"); d.textContent = s == null ? "" : s; return d.innerHTML; }
  function bunyi(ok) {
    try {
      var a = new (window.AudioContext || window.webkitAudioContext)(), o = a.createOscillator(), g = a.createGain();
      o.frequency.value = ok ? 880 : 220; o.connect(g); g.connect(a.destination); g.gain.value = .08;
      o.start(); o.stop(a.currentTime + (ok ? .15 : .35));
    } catch (e) {}
  }
  function tampil(d) {
    hasil.className = "hasil-pindai " + (d.sah ? "ok" : "tolak");
    var j = d.janji, html = '<div class="judul-hasil">' + (d.sah ? "✓ Kedatangan tercatat" : "✕ QR ditolak") + "</div>";
    html += "<p>" + esc(d.pesan) + (j && j.jam ? " Jam datang: <b>" + esc(j.jam) + "</b>." : "") + "</p>";
    if (j) {
      html += '<dl class="ringkas-janji"><dt>Kode</dt><dd>' + esc(j.kode) + "</dd><dt>Tamu</dt><dd>" + esc(j.nama) +
        '</dd><dt>Instansi</dt><dd>' + esc(j.instansi) + "</dd><dt>Menemui</dt><dd>" + esc(j.dituju) +
        "</dd><dt>Keperluan</dt><dd>" + esc(j.keperluan) + "</dd><dt>Jumlah</dt><dd>" + esc(j.jumlah) + " orang</dd></dl>";
      if (d.sah) html += '<p class="kecil" style="margin:.8rem 0 0">' + esc(j.dituju) + " sudah diberi tahu.</p>";
    }
    hasil.innerHTML = html;
    bunyi(d.sah);
  }
  function periksa(token) {
    token = (token || "").trim();
    var kini = Date.now();
    if (!token || sibuk || (token === terakhir && kini - waktuTerakhir < 4000)) return;
    sibuk = true; terakhir = token; waktuTerakhir = kini;
    kirimJSON(<?= json_encode(url('/tu/api/pindai')) ?>, { token: token })
      .then(tampil)
      .catch(function () { tampil({ sah: false, pesan: "Gagal menghubungi server." }); })
      .finally(function () { sibuk = false; });
  }

  document.getElementById("manual").addEventListener("submit", function (e) {
    e.preventDefault(); var i = document.getElementById("token"); periksa(i.value); i.value = ""; terakhir = "";
  });

  tMulai.addEventListener("click", function () {
    if (!window.Html5Qrcode) { tampil({ sah: false, pesan: "Pustaka pemindai belum termuat. Gunakan isian manual." }); return; }
    pemindai = pemindai || new Html5Qrcode("kamera");
    pemindai.start({ facingMode: "environment" }, { fps: 10, qrbox: { width: 240, height: 240 } }, periksa, function () {})
      .then(function () { tMulai.hidden = true; tBerhenti.hidden = false; })
      .catch(function (e) { tampil({ sah: false, pesan: "Kamera tidak dapat dibuka: " + e }); });
  });
  tBerhenti.addEventListener("click", function () {
    if (pemindai) pemindai.stop().then(function () { tMulai.hidden = false; tBerhenti.hidden = true; });
  });
})();
</script>
<?php $skrip = ob_get_clean(); ?>
