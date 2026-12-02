<?php $judul = 'Pengguna'; $layout = 'staf'; ?>
<div class="kepala-halaman">
  <div><h1>Pengguna</h1><p>Akun petugas TU, guru, tenaga kependidikan, dan kepala sekolah. Tamu tidak memerlukan akun.</p></div>
  <a class="tombol" href="<?= url('/tu/pengguna/baru') ?>"><?= ikon('plus') ?> Tambah pengguna</a>
</div>
<section class="kartu">
  <div class="bungkus-tabel">
    <table class="tabel">
      <thead><tr><th>Nama</th><th>Nama pengguna</th><th>Peran</th><th>Surel</th><th>Bisa dituju</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($daftar as $p): ?>
      <tr <?= $p['aktif'] ? '' : 'style="opacity:.55"' ?>>
        <td class="tebal"><?= e($p['nama']) ?><span class="sub"><?= e($p['jabatan']) ?></span></td>
        <td><code><?= e($p['username']) ?></code></td>
        <td><?= e(PERAN[$p['peran']] ?? $p['peran']) ?></td>
        <td class="kecil"><?= e($p['email'] ?: '–') ?></td>
        <td><?= $p['bisa_dituju'] ? 'Ya' : 'Tidak' ?></td>
        <td><?= $p['aktif'] ? '<span class="lencana disetujui">Aktif</span>' : '<span class="lencana">Nonaktif</span>' ?></td>
        <td><a class="tombol garis kecil" href="<?= url('/tu/pengguna/' . $p['pengguna_id']) ?>">Ubah</a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
