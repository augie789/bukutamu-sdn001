<?php $judul = 'Terima kasih'; ?>
<div class="kartu tengah">
  <div style="margin:0 auto .8rem;width:54px;height:54px;border-radius:50%;background:var(--hijau-100);color:var(--hijau-700);display:grid;place-items:center"><?= ikon('centang', 28) ?></div>
  <h1>Terima kasih, <?= e($k['nama_tamu']) ?></h1>
  <p>Kedatangan Anda tercatat pukul <b><?= fmt_jam($k['jam_datang']) ?> WITA</b>.</p>
  <p><b><?= e($k['pihak_nama']) ?></b> sudah diberi tahu. Silakan menunggu di ruang tamu.</p>
</div>
