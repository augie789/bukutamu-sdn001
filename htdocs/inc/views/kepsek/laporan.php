<?php $judul = "Laporan $judul_bulan"; $layout = 'staf';
$gabung = function (array $c, string $pola, string $pemisah) { $o = []; foreach ($c as $n => $j) $o[] = sprintf($pola, e($n), $j); return implode($pemisah, $o); }; ?>
<div class="hanya-cetak" style="text-align:center;margin-bottom:10px">
  <b style="font-size:14px">LAPORAN KUNJUNGAN TAMU — <?= e(mb_strtoupper(NAMA_SEKOLAH)) ?></b><br><?= e(ALAMAT_SEKOLAH) ?><br>Bulan <?= e($judul_bulan) ?>
</div>
<div class="kepala-halaman tidak-cetak">
  <div><h1>Laporan bulanan</h1><p><?= e($judul_bulan) ?></p></div>
  <?= form_get('/laporan', 'class="grup-tombol"') ?>
    <input type="month" name="bulan" value="<?= e($bulan) ?>" onchange="this.form.submit()" aria-label="Bulan" style="width:auto">
    <button class="tombol" type="button" onclick="window.print()"><?= ikon('cetak') ?> Cetak</button>
  </form>
</div>

<div class="stat-grid">
  <div class="stat aksen"><p class="label">Kunjungan</p><div class="nilai"><?= count($data) ?></div></div>
  <div class="stat"><p class="label">Jumlah tamu</p><div class="nilai"><?= $total_orang ?></div><div class="ket">orang</div></div>
  <div class="stat"><p class="label">Per jenis tamu</p><div class="kecil" style="margin-top:.3rem"><?= $rekap['jenis'] ? $gabung($rekap['jenis'], '%s: <b>%d</b>', ' · ') : '–' ?></div></div>
  <div class="stat"><p class="label">Janji temu</p><div class="kecil" style="margin-top:.3rem"><?= $rekap_janji ? $gabung($rekap_janji, '%s: <b>%d</b>', ' · ') : '–' ?></div></div>
</div>

<section class="kartu">
  <div class="kartu-kepala"><h3>Rincian kunjungan</h3>
    <span class="redup kecil">Keperluan: <?= $gabung($rekap['keperluan'], '%s (%d)', ', ') ?></span></div>
  <?php if ($data): ?>
  <div class="bungkus-tabel">
    <table class="tabel">
      <thead><tr><th>No</th><th>Tanggal</th><th>Jam</th><th>Tamu</th><th>Jenis</th><th>Keperluan</th><th>Menemui</th><th>Orang</th><th>Cara catat</th><th>Hasil &amp; saran</th></tr></thead>
      <tbody>
      <?php foreach ($data as $i => $k): ?>
        <tr><td class="angka"><?= $i + 1 ?></td><td class="angka"><?= fmt_tanggal($k['tanggal'], false) ?></td><td class="angka"><?= fmt_jam($k['jam_datang']) ?></td>
          <td><?= e(nama_tampil($k)) ?><span class="sub"><?= e($k['instansi_hubungan']) ?></span></td><td><?= e($k['jenis_tamu']) ?></td>
          <td><?= e($k['nama_keperluan'] ?? 'Tidak tercatat') ?><?php if ($k['keterangan_keperluan']): ?><span class="sub"><?= e($k['keterangan_keperluan']) ?></span><?php endif; ?></td>
          <td><?= e($k['pihak_nama'] ?? '–') ?></td><td class="angka"><?= (int)$k['jumlah_orang'] ?></td><td><?= e(label_cara($k['cara_catat'])) ?></td><td class="kecil"><?= e($k['hasil_saran'] ?: '–') ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?><div class="kosong">Tidak ada kunjungan pada bulan ini.</div><?php endif; ?>
</section>
<div class="hanya-cetak" style="margin-top:24px;display:flex;justify-content:flex-end">
  <div style="text-align:center;width:220px">Samarinda, <?= fmt_tanggal(hari_ini(), false) ?><br>Kepala Sekolah<br><br><br><br>(..............................)</div>
</div>
