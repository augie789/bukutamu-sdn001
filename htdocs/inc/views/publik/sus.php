<?php $judul = 'Kuesioner kemudahan penggunaan'; ?>
<h1>Kuesioner kemudahan penggunaan</h1>
<p class="redup">System Usability Scale (SUS). Pilih angka 1 (sangat tidak setuju) sampai 5 (sangat setuju) untuk setiap pernyataan. Jawaban tidak mencantumkan nama.</p>
<form method="post" class="kartu">
  <?= csrf_isian() ?>
  <div class="isian">
    <label for="responden">Saya menggunakan sistem ini sebagai<span class="wajib">*</span></label>
    <select id="responden" name="responden" required>
      <option value="">Pilih…</option>
      <?php foreach (SUS_RESPONDEN as $k => $v): ?><option value="<?= $k ?>"><?= e($v) ?></option><?php endforeach; ?>
    </select>
  </div>
  <?php foreach (SUS_PERTANYAAN as $i => $p): $nomor = $i + 1; ?>
  <div class="sus-item">
    <p><?= $nomor ?>. <?= e($p) ?></p>
    <div class="skala" role="radiogroup" aria-label="Pernyataan <?= $nomor ?>">
      <?php for ($n = 1; $n <= 5; $n++): ?>
      <label><input type="radio" name="q<?= $nomor ?>" value="<?= $n ?>" required><span><?= $n ?></span></label>
      <?php endfor; ?>
    </div>
    <div class="skala-ket"><span>Sangat tidak setuju</span><span>Sangat setuju</span></div>
  </div>
  <?php endforeach; ?>
  <button class="tombol lebar" type="submit">Kirim jawaban</button>
</form>
