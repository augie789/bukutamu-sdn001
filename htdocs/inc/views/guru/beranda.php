<?php $judul = 'Janji temu saya'; $layout = 'staf';
$rinci_janji = function (array $j): string {
    ob_start(); ?>
<dl class="rinci">
  <dt>Tamu</dt><dd><b><?= e($j['nama_tamu']) ?></b> · <?= e($j['instansi_hubungan']) ?></dd>
  <dt>Jenis</dt><dd><?= e($j['jenis_tamu']) ?></dd>
  <dt>Nomor HP</dt><dd><?= hp($j['no_hp'], $j['pengguna_id']) ?></dd>
  <dt>Keperluan</dt><dd><?= e($j['nama_keperluan']) ?><?= $j['keterangan_keperluan'] ? ' — ' . e($j['keterangan_keperluan']) : '' ?></dd>
  <dt>Jumlah</dt><dd><?= (int)$j['jumlah_orang'] ?> orang<?php if ($j['nama_rombongan']): ?> <span class="redup">(<?= e(str_replace("\n", ', ', $j['nama_rombongan'])) ?>)</span><?php endif; ?></dd>
</dl>
<?php return ob_get_clean();
}; ?>
<div class="kepala-halaman">
  <div><h1>Janji temu saya</h1><p><?= e(label_pengguna($p)) ?> · <?= fmt_tanggal(hari_ini()) ?></p></div>
  <span class="redup kecil" id="status-pantau"><?= ikon('lonceng', 14) ?> Pemberitahuan kedatangan aktif</span>
</div>

<div class="stat-grid">
  <div class="stat <?= $menunggu ? 'aksen' : '' ?>"><p class="label">Menunggu tanggapan</p><div class="nilai" id="jumlah-menunggu"><?= count($menunggu) ?></div></div>
  <div class="stat"><p class="label">Janji hari ini</p><div class="nilai"><?= count($hari_ini_list) ?></div></div>
  <div class="stat"><p class="label">Tamu datang hari ini</p><div class="nilai" id="jumlah-datang"><?= count($kedatangan) ?></div></div>
</div>

<section class="kartu <?= $menunggu ? 'sorot' : '' ?>">
  <div class="kartu-kepala"><h2>Menunggu tanggapan</h2></div>
  <?php if ($menunggu): ?>
  <div class="daftar-janji">
    <?php foreach ($menunggu as $j): $jid = $j['janji_id']; ?>
    <div class="item-janji">
      <div class="atas"><span class="waktu"><?= fmt_waktu($j['waktu_janji']) ?></span><?= lencana($j['status_janji']) ?></div>
      <?= $rinci_janji($j) ?>
      <div class="aksi-janji">
        <form method="post" action="<?= url("/guru/janji/$jid/setujui") ?>">
          <?= csrf_isian() ?>
          <button class="tombol kecil" type="submit"><?= ikon('centang', 15) ?> Setujui</button>
        </form>
        <button class="tombol garis kecil" type="button" onclick="this.closest('.item-janji').querySelector('.panel-ulang').hidden ^= 1"><?= ikon('jam', 15) ?> Jadwalkan ulang</button>
        <button class="tombol bahaya-garis kecil" type="button" onclick="this.closest('.item-janji').querySelector('.panel-tolak').hidden ^= 1"><?= ikon('silang', 15) ?> Tolak</button>
      </div>
      <form class="panel-aksi panel-ulang" method="post" action="<?= url("/guru/janji/$jid/jadwal-ulang") ?>" hidden>
        <?= csrf_isian() ?>
        <div class="baris-isian">
          <div class="isian"><label>Waktu baru</label><input type="datetime-local" name="waktu_baru" required step="900"></div>
          <div class="isian"><label>Catatan untuk tamu</label><input type="text" name="catatan" maxlength="255" placeholder="Mis. saya mengajar pada jam tersebut"></div>
        </div>
        <button class="tombol amber kecil" type="submit">Kirim jadwal baru</button>
      </form>
      <form class="panel-aksi panel-tolak" method="post" action="<?= url("/guru/janji/$jid/tolak") ?>" hidden>
        <?= csrf_isian() ?>
        <div class="isian"><label>Alasan (opsional)</label><input type="text" name="catatan" maxlength="255"></div>
        <button class="tombol bahaya kecil" type="submit">Tolak janji</button>
      </form>
    </div>
    <?php endforeach; ?>
  </div>
  <?php else: ?><div class="kosong">Tidak ada janji yang menunggu tanggapan.</div><?php endif; ?>
</section>

<div class="grid-2">
  <section class="kartu" id="kedatangan">
    <div class="kartu-kepala"><h2>Tamu datang hari ini</h2></div>
    <div id="daftar-datang">
    <?php foreach ($kedatangan as $k): ?>
      <div class="item-janji" style="margin-bottom:.75rem">
        <div class="atas"><span class="waktu"><?= fmt_jam($k['jam_datang']) ?> · <?= e($k['nama_tamu']) ?></span><span class="lencana polos"><?= e(label_cara($k['cara_catat'])) ?></span></div>
        <div class="kecil redup" style="margin:.25rem 0 .6rem"><?= e($k['instansi_hubungan']) ?> · <?= (int)$k['jumlah_orang'] ?> orang · <?= e($k['nama_keperluan'] ?? '') ?><?= $k['keterangan_keperluan'] ? ' — ' . e($k['keterangan_keperluan']) : '' ?> · <?= hp($k['no_hp'], $k['pengguna_id']) ?></div>
        <form method="post" action="<?= url('/guru/kunjungan/' . $k['kunjungan_id'] . '/hasil') ?>" class="grup-tombol" style="flex-wrap:nowrap">
          <?= csrf_isian() ?>
          <input type="text" name="hasil_saran" value="<?= e($k['hasil_saran']) ?>" placeholder="Catatan hasil kunjungan" style="padding:.45rem .6rem">
          <button class="tombol garis kecil" type="submit">Simpan</button>
        </form>
      </div>
    <?php endforeach; ?>
    <?php if (!$kedatangan): ?><div class="kosong" id="kosong-datang">Belum ada tamu yang datang untuk Anda hari ini.</div><?php endif; ?>
    </div>
  </section>

  <section class="kartu">
    <div class="kartu-kepala"><h2>Jadwal hari ini</h2></div>
    <?php foreach ($hari_ini_list as $j): ?>
      <div class="item-janji" style="margin-bottom:.6rem"><div class="atas"><span class="waktu"><?= fmt_jam($j['waktu_janji']) ?> · <?= e($j['nama_tamu']) ?></span><?= lencana($j['status_janji']) ?></div>
        <div class="kecil redup"><?= e($j['nama_keperluan']) ?> · <?= (int)$j['jumlah_orang'] ?> orang</div></div>
    <?php endforeach; ?>
    <?php if (!$hari_ini_list): ?><div class="kosong">Tidak ada janji hari ini.</div><?php endif; ?>
    <h3 style="margin-top:1.2rem">Akan datang</h3>
    <?php foreach ($akan_datang as $j): ?>
      <div class="item-janji" style="margin-bottom:.6rem"><div class="atas"><span class="waktu"><?= fmt_waktu($j['waktu_janji']) ?></span><?= lencana($j['status_janji']) ?></div>
        <div class="kecil redup"><?= e($j['nama_tamu']) ?> · <?= e($j['nama_keperluan']) ?></div></div>
    <?php endforeach; ?>
    <?php if (!$akan_datang): ?><div class="kosong">Belum ada janji yang disetujui untuk hari berikutnya.</div><?php endif; ?>
  </section>
</div>

<?php if ($riwayat): ?>
<section class="kartu">
  <div class="kartu-kepala"><h2>Riwayat kunjungan</h2><span class="redup kecil">15 terakhir</span></div>
  <div class="bungkus-tabel">
    <table class="tabel">
      <thead><tr><th>Tanggal</th><th>Tamu</th><th>Keperluan</th><th>Hasil</th></tr></thead>
      <tbody><?php foreach ($riwayat as $k): ?><tr><td class="angka"><?= fmt_tanggal($k['tanggal'], false) ?><span class="sub"><?= fmt_jam($k['jam_datang']) ?></span></td><td><?= e($k['nama_tamu']) ?><span class="sub"><?= e($k['instansi_hubungan']) ?></span></td><td><?= e($k['nama_keperluan'] ?? '–') ?></td><td class="kecil"><?= e($k['hasil_saran'] ?: '–') ?></td></tr><?php endforeach; ?></tbody>
    </table>
  </div>
</section>
<?php endif; ?>
<?php ob_start(); ?>
<script>
(function () {
  var sejak = <?= (int)$id_terakhir ?>, judulAsli = document.title, api = <?= json_encode(url('/guru/api/kedatangan')) ?>;
  if ("Notification" in window && Notification.permission === "default") {
    document.addEventListener("click", function minta() { Notification.requestPermission(); document.removeEventListener("click", minta); }, { once: true });
  }
  function pantau() {
    fetch(api + (api.indexOf("?") < 0 ? "?" : "&") + "sejak=" + sejak, { credentials: "same-origin" })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        document.getElementById("jumlah-menunggu").textContent = d.menunggu;
        if (!d.kedatangan.length) return;
        d.kedatangan.forEach(function (k) {
          sejak = Math.max(sejak, k.id);
          var isi = k.instansi + " · " + k.jumlah + " orang · tiba pukul " + k.jam;
          tampilToast("Tamu Anda sudah datang: " + k.nama, isi, 30000);
          if ("Notification" in window && Notification.permission === "granted") new Notification("Tamu sudah datang: " + k.nama, { body: isi });
        });
        document.title = "(" + d.kedatangan.length + ") Tamu datang · " + judulAsli;
        setTimeout(function () { location.reload(); }, 8000);
      })
      .catch(function () {});
  }
  setInterval(pantau, 15000);
})();
</script>
<?php $skrip = ob_get_clean(); ?>
