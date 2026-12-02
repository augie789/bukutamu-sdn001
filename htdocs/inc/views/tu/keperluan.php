<?php $judul = 'Keperluan'; $layout = 'staf'; ?>
<div class="kepala-halaman"><div><h1>Keperluan kunjungan</h1><p>Isi awal diambil dari enam kategori keperluan pada buku tamu lama.</p></div></div>
<div class="grid-3">
  <section class="kartu">
    <table class="tabel">
      <thead><tr><th>Nama keperluan</th><th class="kanan">Dipakai</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($daftar as $kp): $n = (int)$kp['n']; ?>
      <tr>
        <td>
          <form method="post" class="grup-tombol" style="flex-wrap:nowrap">
            <?= csrf_isian() ?>
            <input type="hidden" name="aksi" value="ubah"><input type="hidden" name="keperluan_id" value="<?= $kp['keperluan_id'] ?>">
            <input type="text" name="nama_keperluan" value="<?= e($kp['nama_keperluan']) ?>" aria-label="Nama keperluan" style="padding:.45rem .6rem">
            <button class="tombol garis kecil" type="submit">Simpan</button>
          </form>
        </td>
        <td class="kanan angka"><?= $n ?></td>
        <td>
          <form method="post">
            <?= csrf_isian() ?>
            <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="keperluan_id" value="<?= $kp['keperluan_id'] ?>">
            <button class="tombol bahaya-garis kecil" type="submit" <?= $n ? 'disabled title="Sudah dipakai"' : '' ?> data-konfirmasi="Hapus keperluan ini?">Hapus</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </section>
  <form method="post" class="kartu">
    <?= csrf_isian() ?>
    <input type="hidden" name="aksi" value="tambah">
    <h3>Tambah keperluan</h3>
    <div class="isian"><label for="nama_keperluan">Nama keperluan</label><input type="text" id="nama_keperluan" name="nama_keperluan" required></div>
    <button class="tombol" type="submit">Tambah</button>
  </form>
</div>
