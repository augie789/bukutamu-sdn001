<?php $judul = 'Ubah kunjungan'; $layout = 'staf'; ?>
<div class="kepala-halaman"><div><h1>Kunjungan <?= e($k['nama_tamu']) ?></h1>
  <p><?= $k['tanggal'] ? fmt_tanggal($k['tanggal']) : 'Tanpa tanggal' ?> · <?= fmt_jam($k['jam_datang']) ?> · <?= e(label_cara($k['cara_catat'])) ?></p></div></div>
<div class="grid-2" style="max-width:1000px">
  <form method="post" class="kartu">
    <?= csrf_isian() ?>
    <div class="isian"><label for="keterangan_keperluan">Keterangan keperluan</label><input type="text" id="keterangan_keperluan" name="keterangan_keperluan" value="<?= e($k['keterangan_keperluan']) ?>"></div>
    <div class="isian"><label for="jumlah_orang">Jumlah orang</label><input type="number" min="1" id="jumlah_orang" name="jumlah_orang" value="<?= (int)$k['jumlah_orang'] ?>"></div>
    <div class="isian"><label for="nama_rombongan">Nama anggota rombongan</label><textarea id="nama_rombongan" name="nama_rombongan"><?= e($k['nama_rombongan']) ?></textarea></div>
    <div class="isian"><label for="hasil_saran">Hasil dan saran</label><textarea id="hasil_saran" name="hasil_saran"><?= e($k['hasil_saran']) ?></textarea></div>
    <div class="grup-tombol"><button class="tombol" type="submit">Simpan</button><a class="tombol garis" href="<?= url('/tu/kunjungan') ?>">Kembali</a></div>
  </form>
  <div class="kartu datar">
    <h3>Data tamu</h3>
    <dl class="ringkas-janji">
      <dt>Nama</dt><dd><?= e($k['nama_tamu']) ?></dd>
      <dt>Instansi</dt><dd><?= e($k['instansi_hubungan']) ?></dd>
      <dt>Jenis</dt><dd><?= e($k['jenis_tamu']) ?></dd>
      <dt>Nomor HP</dt><dd><?= hp($k['no_hp'], $k['pengguna_id']) ?></dd>
      <dt>Keperluan</dt><dd><?= e($k['nama_keperluan'] ?? 'Tidak tercatat') ?></dd>
      <dt>Menemui</dt><dd><?= e($k['pihak_nama'] ?? '–') ?></dd>
      <?php if ($k['kode_janji']): ?><dt>Kode janji</dt><dd><?= e($k['kode_janji']) ?></dd><?php endif; ?>
      <?php if ($k['kelompok_kunjungan']): ?><dt>Kelompok</dt><dd><?= e($k['kelompok_kunjungan']) ?></dd><?php endif; ?>
    </dl>
  </div>
</div>
