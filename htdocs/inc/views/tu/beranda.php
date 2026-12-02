<?php $judul = 'Tamu hari ini'; $layout = 'staf';
$aktif = count(array_filter($janji, fn($j) => in_array($j['status_janji'], ['disetujui', 'dijadwalkan_ulang', 'hadir'], true)));
$hadir = count(array_filter($janji, fn($j) => $j['status_janji'] === 'hadir')); ?>
<div class="kepala-halaman">
  <div><h1>Tamu hari ini</h1><p><?= fmt_tanggal(hari_ini()) ?></p></div>
  <div class="grup-tombol">
    <a class="tombol garis" href="<?= url('/tu/layar') ?>" target="_blank"><?= ikon('layar') ?> Buka layar QR</a>
    <a class="tombol garis" href="<?= url('/tu/pindai') ?>"><?= ikon('pindai') ?> Pindai QR janji</a>
    <a class="tombol" href="<?= url('/tu/tamu-baru') ?>"><?= ikon('plus') ?> Isikan tamu</a>
  </div>
</div>

<div class="stat-grid">
  <div class="stat aksen"><p class="label">Kunjungan hari ini</p><div class="nilai"><?= count($kunjungan) ?></div><div class="ket"><?= $jumlah_orang ?> orang</div></div>
  <div class="stat"><p class="label">Janji temu hari ini</p><div class="nilai"><?= $aktif ?></div><div class="ket"><?= $hadir ?> sudah hadir</div></div>
  <div class="stat"><p class="label">Menunggu tanggapan guru</p><div class="nilai"><?= $menunggu ?></div><div class="ket">semua tanggal</div></div>
</div>

<div class="grid-3">
  <section class="kartu">
    <div class="kartu-kepala"><h2>Kedatangan</h2><a class="kecil" href="<?= url('/tu/kunjungan') ?>">Semua data →</a></div>
    <?php if ($kunjungan): ?>
    <div class="bungkus-tabel">
      <table class="tabel">
        <thead><tr><th>Jam</th><th>Tamu</th><th>Menemui</th><th>Keperluan</th><th>Orang</th><th>Cara</th></tr></thead>
        <tbody>
        <?php foreach ($kunjungan as $k): ?>
          <tr>
            <td class="angka tebal"><?= fmt_jam($k['jam_datang']) ?></td>
            <td><?= e($k['nama_tamu']) ?><span class="sub"><?= e($k['instansi_hubungan']) ?> · <?= hp($k['no_hp'], $k['pengguna_id']) ?></span></td>
            <td><?= e($k['pihak_nama'] ?? '–') ?></td>
            <td><?= e($k['nama_keperluan'] ?? '–') ?><?php if ($k['keterangan_keperluan']): ?><span class="sub"><?= e($k['keterangan_keperluan']) ?></span><?php endif; ?></td>
            <td class="angka"><?= (int)$k['jumlah_orang'] ?></td>
            <td><span class="lencana polos"><?= e(label_cara($k['cara_catat'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?><div class="kosong">Belum ada tamu hari ini.</div><?php endif; ?>
  </section>

  <section class="kartu">
    <div class="kartu-kepala"><h2>Janji temu hari ini</h2></div>
    <?php if ($janji): ?>
    <div class="daftar-janji">
      <?php foreach ($janji as $j): ?>
      <div class="item-janji">
        <div class="atas"><span class="waktu"><?= fmt_jam($j['waktu_janji']) ?></span><?= lencana($j['status_janji']) ?></div>
        <div style="margin-top:.35rem"><?= e($j['nama_tamu']) ?><span class="sub redup kecil" style="display:block">→ <?= e($j['pihak_nama']) ?> · <?= (int)$j['jumlah_orang'] ?> orang</span></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?><div class="kosong">Tidak ada janji temu hari ini.</div><?php endif; ?>
  </section>
</div>
