<?php $judul = 'Dashboard kunjungan'; $layout = 'staf'; ?>
<div class="kepala-halaman">
  <div><h1>Dashboard kunjungan tamu</h1><p>Rekap kunjungan dari buku tamu lama dan buku tamu digital.</p></div>
  <?= form_get('/dashboard', 'class="grup-tombol"') ?>
    <select name="tahun" onchange="this.form.submit()" aria-label="Tahun" style="width:auto">
      <option value="semua">Semua tahun</option>
      <?php foreach ($tahun_ada as $t): ?><option value="<?= $t ?>" <?= $tahun === (string)$t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
    </select>
    <a class="tombol garis" href="<?= url('/laporan') ?>"><?= ikon('laporan') ?> Laporan bulanan</a>
  </form>
</div>

<div class="stat-grid">
  <div class="stat aksen"><p class="label">Total kunjungan</p><div class="nilai"><?= angka_ribuan($ringkas['kunjungan']) ?></div><div class="ket"><?= $tahun !== 'semua' ? e($tahun) : 'sejak 2017' ?></div></div>
  <div class="stat"><p class="label">Total tamu</p><div class="nilai"><?= angka_ribuan($ringkas['orang']) ?></div><div class="ket">orang</div></div>
  <div class="stat"><p class="label">Datang berombongan</p><div class="nilai"><?= $ringkas['rombongan'] ?>%</div><div class="ket">kunjungan &gt; 1 orang</div></div>
  <div class="stat"><p class="label">Kunjungan bulan ini</p><div class="nilai"><?= $ringkas['bulan_ini'] ?></div><div class="ket"><?= e($ringkas['nama_bulan']) ?></div></div>
  <div class="stat"><p class="label">Janji menunggu</p><div class="nilai"><?= $ringkas['menunggu'] ?></div><div class="ket">perlu tanggapan guru</div></div>
</div>

<div class="grid-3">
  <section class="kartu"><div class="kartu-kepala"><h3 id="judul-tren"><?= e($grafik['tren']['judul']) ?></h3></div><div class="grafik"><canvas id="g-tren"></canvas></div></section>
  <section class="kartu"><div class="kartu-kepala"><h3>Jenis tamu</h3></div><div class="grafik"><canvas id="g-jenis"></canvas></div></section>
</div>
<div class="grid-2">
  <section class="kartu"><div class="kartu-kepala"><h3>Per hari</h3><span class="redup kecil">Persiapkan petugas lebih banyak pada hari tersibuk</span></div><div class="grafik"><canvas id="g-hari"></canvas></div></section>
  <section class="kartu"><div class="kartu-kepala"><h3>Per jam kedatangan</h3><span class="redup kecil"><?= $ringkas['dengan_jam'] ?> kunjungan tercatat jamnya</span></div>
    <?php if ($ringkas['dengan_jam']): ?><div class="grafik"><canvas id="g-jam"></canvas></div>
    <?php else: ?><div class="kosong">Jam kedatangan belum pernah tercatat di buku lama. Grafik ini terisi setelah buku tamu digital dipakai.</div><?php endif; ?>
  </section>
</div>
<div class="grid-2">
  <section class="kartu"><div class="kartu-kepala"><h3>Keperluan</h3></div><div class="grafik"><canvas id="g-keperluan"></canvas></div></section>
  <section class="kartu"><div class="kartu-kepala"><h3>Kelompok kunjungan</h3><span class="redup kecil">dari skema Scientific Method</span></div>
    <?php if ($grafik['kelompok']['label']): ?><div class="grafik"><canvas id="g-kelompok"></canvas></div>
    <?php else: ?><div class="kosong">Belum ada label kelompok. Unggah CSV label di menu <a href="<?= url('/tu/impor') ?>">Impor buku lama</a>.</div><?php endif; ?>
  </section>
</div>

<section class="kartu">
  <div class="kartu-kepala"><h3>Tamu hari ini</h3><span class="redup kecil"><?= count($tamu_hari_ini) ?> kunjungan</span></div>
  <?php if ($tamu_hari_ini): ?>
  <div class="bungkus-tabel"><table class="tabel">
    <thead><tr><th>Jam</th><th>Tamu</th><th>Jenis</th><th>Menemui</th><th>Keperluan</th><th>Orang</th></tr></thead>
    <tbody><?php foreach ($tamu_hari_ini as $k): ?><tr><td class="angka tebal"><?= fmt_jam($k['jam_datang']) ?></td><td><?= e($k['nama_tamu']) ?><span class="sub"><?= e($k['instansi_hubungan']) ?></span></td><td><?= e($k['jenis_tamu']) ?></td><td><?= e($k['pihak_nama'] ?? '–') ?></td><td><?= e($k['nama_keperluan'] ?? '–') ?></td><td class="angka"><?= (int)$k['jumlah_orang'] ?></td></tr><?php endforeach; ?></tbody>
  </table></div>
  <?php else: ?><div class="kosong">Belum ada tamu hari ini.</div><?php endif; ?>
</section>
<?php ob_start(); ?>
<script src="<?= aset('vendor/chart.umd.min.js') ?>"></script>
<script>window.Chart || document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"><\/script>')</script>
<script>
(function () {
  if (!window.Chart) return;
  var G = <?= json_encode($grafik, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
  var HIJAU = "#17614a", WARNA = ["#17614a", "#d98a1c", "#1d5fa8", "#b4497a", "#6a8f2d", "#6941c6", "#9aa39e"];
  Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
  Chart.defaults.color = "#46534d";
  Chart.defaults.plugins.legend.display = false;
  var dasar = { responsive: true, maintainAspectRatio: false,
    scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: "#eff1ec" } } } };
  function batang(id, data, opsi) {
    var el = document.getElementById(id); if (!el) return;
    new Chart(el, { type: "bar", data: { labels: data.label, datasets: [{ data: data.nilai, backgroundColor: (opsi && opsi.warna) || HIJAU, borderRadius: 6, maxBarThickness: 46 }] },
      options: Object.assign({}, dasar, opsi && opsi.horizontal ? { indexAxis: "y", scales: { x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: "#eff1ec" } }, y: { grid: { display: false } } } } : {}) });
  }
  batang("g-tren", G.tren);
  batang("g-hari", G.hari, { warna: "#1d7a5c" });
  batang("g-jam", G.jam, { warna: "#d98a1c" });
  batang("g-keperluan", G.keperluan, { horizontal: true, warna: WARNA });
  batang("g-kelompok", G.kelompok, { horizontal: true, warna: WARNA });
  var j = document.getElementById("g-jenis");
  if (j) new Chart(j, { type: "doughnut", data: { labels: G.jenis.label, datasets: [{ data: G.jenis.nilai, backgroundColor: WARNA, borderWidth: 2, borderColor: "#fff" }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: "62%", plugins: { legend: { display: true, position: "bottom", labels: { boxWidth: 10, boxHeight: 10, padding: 10, font: { size: 11 } } } } } });
})();
</script>
<?php $skrip = ob_get_clean(); ?>
