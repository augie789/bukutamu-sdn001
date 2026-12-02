<?php $judul = 'Semua janji temu'; $layout = 'staf'; ?>
<div class="kepala-halaman"><div><h1>Semua janji temu</h1><p>Persetujuan dilakukan oleh pihak yang dituju di halaman masing-masing.</p></div></div>
<section class="kartu">
  <nav class="tab">
    <a href="<?= url('/tu/janji') ?>" class="<?= $status === '' ? 'aktif' : '' ?>">Semua</a>
    <?php foreach (STATUS_JANJI as $k => $v): ?><a href="<?= e(url('/tu/janji', ['status' => $k])) ?>" class="<?= $status === $k ? 'aktif' : '' ?>"><?= e($v) ?></a><?php endforeach; ?>
  </nav>
  <?php if ($hal['items']): ?>
  <div class="bungkus-tabel">
    <table class="tabel">
      <thead><tr><th>Waktu janji</th><th>Kode</th><th>Tamu</th><th>Menemui</th><th>Keperluan</th><th>Orang</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($hal['items'] as $j): ?>
      <tr>
        <td class="angka"><?= fmt_tanggal($j['waktu_janji'], false) ?><span class="sub"><?= fmt_jam($j['waktu_janji']) ?> WITA</span></td>
        <td><code><?= e($j['kode_janji']) ?></code></td>
        <td><?= e($j['nama_tamu']) ?><span class="sub"><?= e($j['instansi_hubungan']) ?> · <?= hp($j['no_hp'], $j['pengguna_id']) ?></span></td>
        <td><?= e($j['pihak_nama']) ?></td>
        <td><?= e($j['nama_keperluan']) ?><?php if ($j['keterangan_keperluan']): ?><span class="sub"><?= e($j['keterangan_keperluan']) ?></span><?php endif; ?></td>
        <td class="angka"><?= (int)$j['jumlah_orang'] ?></td>
        <td><?= lencana($j['status_janji']) ?><?php if ($j['dipakai_pada']): ?><span class="sub">datang <?= fmt_jam($j['dipakai_pada']) ?></span><?php endif; ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= navigasi_halaman($hal, '/tu/janji', ['status' => $status]) ?>
  <?php else: ?><div class="kosong">Belum ada janji temu.</div><?php endif; ?>
</section>
