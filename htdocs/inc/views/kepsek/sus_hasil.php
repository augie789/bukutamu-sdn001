<?php $judul = 'Hasil System Usability Scale'; $layout = 'staf'; ?>
<div class="kepala-halaman">
  <div><h1>Hasil System Usability Scale</h1><p>Target keberhasilan: rata-rata skor minimal <?= TARGET_SUS ?>.</p></div>
  <a class="tombol garis" href="<?= url('/sus') ?>" target="_blank"><?= ikon('survei') ?> Buka kuesioner</a>
</div>

<div class="stat-grid">
  <div class="stat aksen"><p class="label">Rata-rata skor SUS</p><div class="nilai"><?= $r['rata'] ?? '–' ?></div><div class="ket"><?= e($r['kategori']) ?></div></div>
  <div class="stat"><p class="label">Responden</p><div class="nilai"><?= $r['n'] ?></div></div>
  <?php foreach ($r['per'] as $v): ?>
  <div class="stat"><p class="label"><?= e($v['label']) ?></p><div class="nilai"><?= $v['rata'] ?? '–' ?></div><div class="ket"><?= $v['n'] ?> responden</div></div>
  <?php endforeach; ?>
</div>

<section class="kartu">
  <h3>Posisi terhadap target</h3>
  <div class="meter"><i style="width:<?= $r['rata'] ?? 0 ?>%"></i><span class="target" style="left:<?= TARGET_SUS ?>%"></span></div>
  <?php if ($r['rata'] === null): ?><p class="redup">Belum ada jawaban. Bagikan tautan kuesioner <code><?= e(url_penuh('/sus')) ?></code> kepada tamu, guru, dan petugas TU setelah uji coba.</p>
  <?php elseif ($r['rata'] >= TARGET_SUS): ?><div class="pesan sukses">Target tercapai: rata-rata <?= $r['rata'] ?> ≥ <?= TARGET_SUS ?>.</div>
  <?php else: ?><div class="pesan peringatan">Belum mencapai target: rata-rata <?= $r['rata'] ?> &lt; <?= TARGET_SUS ?>.</div><?php endif; ?>
</section>

<?php if ($r['data']): ?>
<section class="kartu">
  <div class="kartu-kepala"><h3>Jawaban terbaru</h3><span class="redup kecil">Data lengkap: <code>storage/sus.csv</code></span></div>
  <div class="bungkus-tabel"><table class="tabel">
    <thead><tr><th>Waktu</th><th>Responden</th><?php for ($i = 1; $i <= 10; $i++): ?><th class="tengah">Q<?= $i ?></th><?php endfor; ?><th class="kanan">Skor</th></tr></thead>
    <tbody><?php foreach ($r['data'] as $d): ?><tr><td class="angka"><?= e(substr($d['waktu'], 0, 16)) ?></td><td><?= e(SUS_RESPONDEN[$d['responden']] ?? $d['responden']) ?></td><?php for ($i = 1; $i <= 10; $i++): ?><td class="tengah angka"><?= e($d["q$i"]) ?></td><?php endfor; ?><td class="kanan tebal angka"><?= e($d['skor']) ?></td></tr><?php endforeach; ?></tbody>
  </table></div>
</section>
<?php endif; ?>
