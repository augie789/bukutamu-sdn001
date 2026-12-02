<?php $judul = 'Data kunjungan'; $layout = 'staf'; ?>
<div class="kepala-halaman">
  <div><h1>Data kunjungan</h1><p>Seluruh kunjungan, termasuk data impor buku lama sejak 2017.</p></div>
  <a class="tombol" href="<?= url('/tu/tamu-baru') ?>"><?= ikon('plus') ?> Isikan tamu</a>
</div>
<section class="kartu">
  <?= form_get('/tu/kunjungan', 'class="saring"') ?>
    <div class="isian" style="flex:2 1 220px"><label for="cari">Cari</label><input type="search" id="cari" name="cari" value="<?= e($f['cari']) ?>" placeholder="Nama, instansi, HP, keterangan"></div>
    <div class="isian"><label for="bulan">Bulan</label><input type="month" id="bulan" name="bulan" value="<?= e($f['bulan']) ?>"></div>
    <div class="isian"><label for="cara">Cara catat</label>
      <select id="cara" name="cara"><option value="">Semua</option><?php foreach (CARA_CATAT as $k => $v): ?><option value="<?= $k ?>" <?= $f['cara'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
    <div class="isian"><label for="jenis">Jenis tamu</label>
      <select id="jenis" name="jenis"><option value="">Semua</option><?php foreach (array_merge(JENIS_TAMU, ['Tidak tercatat']) as $j): ?><option <?= $f['jenis'] === $j ? 'selected' : '' ?>><?= e($j) ?></option><?php endforeach; ?></select></div>
    <div style="flex:0 0 auto" class="grup-tombol"><button class="tombol" type="submit"><?= ikon('cari') ?> Saring</button><?php if (array_filter($f)): ?><a class="tombol garis" href="<?= url('/tu/kunjungan') ?>">Reset</a><?php endif; ?></div>
  </form>
  <?php if ($hal['items']): ?>
  <div class="bungkus-tabel">
    <table class="tabel">
      <thead><tr><th>Tanggal</th><th>Tamu</th><th>Jenis</th><th>Keperluan</th><th>Menemui</th><th>Orang</th><th>Hasil &amp; saran</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($hal['items'] as $k): ?>
        <tr>
          <td class="angka"><?= $k['tanggal'] ? fmt_tanggal($k['tanggal'], false) : e($k['hari_tertulis']) . ' (tanpa tanggal)' ?><span class="sub"><?= fmt_jam($k['jam_datang']) ?> · <?= e(label_cara($k['cara_catat'])) ?></span></td>
          <td><?= e($k['nama_tamu']) ?><span class="sub"><?= e($k['instansi_hubungan']) ?><?php if ($k['no_hp']): ?> · <?= hp($k['no_hp'], $k['pengguna_id']) ?><?php endif; ?></span></td>
          <td><?= e($k['jenis_tamu']) ?></td>
          <td><?= e($k['nama_keperluan'] ?? 'Tidak tercatat') ?><?php if ($k['keterangan_keperluan']): ?><span class="sub"><?= e($k['keterangan_keperluan']) ?></span><?php endif; ?></td>
          <td><?= e($k['pihak_nama'] ?? '–') ?></td>
          <td class="angka"><?= (int)$k['jumlah_orang'] ?></td>
          <td class="kecil"><?= e($k['hasil_saran'] ?: '–') ?></td>
          <td><a class="tombol garis kecil" href="<?= url('/tu/kunjungan/' . $k['kunjungan_id']) ?>" aria-label="Ubah"><?= ikon('pena', 14) ?></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= navigasi_halaman($hal, '/tu/kunjungan', $f) ?>
  <?php else: ?><div class="kosong">Tidak ada data yang cocok.</div><?php endif; ?>
</section>
