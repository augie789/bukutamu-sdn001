<?php $judul = 'Impor buku tamu lama'; $layout = 'staf'; ?>
<div class="kepala-halaman">
  <div><h1>Impor buku tamu lama</h1><p>Masukkan rekap buku kunjungan (Excel) ke basis data agar dashboard langsung berisi riwayat.</p></div>
</div>

<?php if ($sudah): ?>
<div class="pesan sukses">Data buku lama sudah diimpor: <b><?= $sudah ?></b> kunjungan. Lihat di <a href="<?= e(url('/tu/kunjungan', ['cara' => 'impor_buku_lama'])) ?>">Data kunjungan</a>.</div>
<?php endif; ?>

<div class="grid-3">
  <section class="kartu">
    <h2>1. Unggah file Excel</h2>
    <p class="redup kecil">Format sama dengan <code>Final_Data_Kunjungan_SDN_001.xlsx</code>: lembar <b>Buku Tamu</b> dengan kolom No, Hari/Tanggal, Nama/Jabatan/NIP/No. HP, Jenis Tamu, Kategori Keperluan, Jumlah Orang, Maksud Kunjungan, Hasil Kunjungan dan Saran.</p>
    <form method="post" enctype="multipart/form-data" class="grup-tombol">
      <?= csrf_isian() ?>
      <input type="hidden" name="aksi" value="pratinjau">
      <input type="file" name="berkas" accept=".xlsx" required style="flex:1">
      <button class="tombol garis" type="submit"><?= ikon('cari') ?> Pratinjau</button>
    </form>
  </section>
  <section class="kartu datar">
    <h3>Cara pemecahan kolom</h3>
    <p class="kecil" style="margin:0">Kolom <i>Nama / Jabatan / NIP / No. HP</i> dipecah: nama pertama → nama tamu, nama lainnya → anggota rombongan, bagian tengah → instansi, nomor 08… → nomor HP. Jam datang dibiarkan kosong karena memang tidak tercatat di buku lama.</p>
  </section>
</div>

<?php if ($pratinjau): ?>
<section class="kartu">
  <div class="kartu-kepala">
    <h2>2. Periksa hasil pemecahan</h2>
    <?php if (!$sudah): ?>
    <form method="post">
      <?= csrf_isian() ?>
      <input type="hidden" name="aksi" value="impor">
      <button class="tombol" type="submit" data-konfirmasi="Impor <?= $pratinjau['baris'] ?> kunjungan ke basis data?"><?= ikon('unduh') ?> Impor <?= $pratinjau['baris'] ?> kunjungan</button>
    </form>
    <?php endif; ?>
  </div>
  <div class="stat-grid">
    <div class="stat aksen"><p class="label">Kunjungan</p><div class="nilai"><?= $pratinjau['baris'] ?></div></div>
    <div class="stat"><p class="label">Jumlah orang</p><div class="nilai"><?= $pratinjau['orang'] ?></div></div>
    <div class="stat"><p class="label">Mencantumkan nomor HP</p><div class="nilai"><?= $pratinjau['dengan_hp'] ?></div></div>
    <div class="stat"><p class="label">Tanpa tanggal</p><div class="nilai"><?= $pratinjau['tanpa_tanggal'] ?></div></div>
  </div>
  <div class="bungkus-tabel">
    <table class="tabel">
      <thead><tr><th>No</th><th>Tanggal</th><th>Nama tamu</th><th>Rombongan</th><th>Instansi</th><th>Nomor HP</th><th>Jenis</th><th>Keperluan</th><th>Orang</th></tr></thead>
      <tbody>
      <?php foreach ($pratinjau['contoh'] as $r): ?>
        <tr><td class="angka"><?= $r['no'] ?></td><td class="angka"><?= $r['tanggal'] ? fmt_tanggal($r['tanggal'], false) : e($r['hari']) . ' (tanpa tanggal)' ?></td>
          <td class="tebal"><?= e($r['nama_tamu']) ?></td><td class="kecil"><?= e(implode(', ', $r['rombongan']) ?: '–') ?></td>
          <td><?= e($r['instansi'] ?: '–') ?></td><td class="angka"><?= e($r['no_hp'] ?: '–') ?></td><td><?= e($r['jenis_tamu']) ?></td><td><?= e($r['kategori']) ?></td><td class="angka"><?= $r['jumlah_orang'] ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p class="redup kecil" style="margin:.8rem 0 0">Menampilkan <?= count($pratinjau['contoh']) ?> baris pertama dari <?= $pratinjau['baris'] ?>.</p>
</section>
<?php endif; ?>

<section class="kartu">
  <h2>Label kelompok kunjungan (Scientific Method)</h2>
  <p class="redup kecil">Unggah CSV hasil analisis dengan kolom <code>kunjungan_id,kelompok_kunjungan</code> (mis. <code>label_kelompok.csv</code>) untuk mengisi grafik "Kelompok kunjungan" di dashboard.</p>
  <form method="post" enctype="multipart/form-data" class="grup-tombol">
    <?= csrf_isian() ?>
    <input type="hidden" name="aksi" value="label">
    <input type="file" name="berkas" accept=".csv" required style="flex:1">
    <button class="tombol garis" type="submit"><?= ikon('unduh') ?> Impor label</button>
  </form>
</section>
