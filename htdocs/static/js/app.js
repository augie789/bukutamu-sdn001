/* Skrip umum Buku Tamu Digital */
(function () {
  "use strict";

  window.csrfToken = function () {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.content : "";
  };

  window.kirimJSON = function (url, data) {
    return fetch(url, {
      method: "POST",
      headers: { "Content-Type": "application/json", "X-CSRFToken": csrfToken() },
      body: JSON.stringify(data || {}),
      credentials: "same-origin",
    }).then(function (r) { return r.json(); });
  };

  window.tampilToast = function (judul, isi, lama) {
    var wadah = document.getElementById("wadah-toast");
    if (!wadah) return;
    var el = document.createElement("div");
    el.className = "toast";
    var b = document.createElement("b"); b.textContent = judul;
    var s = document.createElement("span"); s.textContent = isi;
    el.appendChild(b); el.appendChild(s);
    wadah.appendChild(el);
    setTimeout(function () { el.remove(); }, lama || 12000);
  };

  // Gambar QR (SVG) di peramban dengan static/vendor/qrcode.js
  window.buatSvgQr = function (teks, sel) {
    var qr = qrcode(0, "M");
    qr.addData(teks);
    qr.make();
    return qr.createSvgTag({ cellSize: sel || 10, margin: (sel || 10) * 2, scalable: true });
  };

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-qr]").forEach(function (el) {
      el.innerHTML = buatSvgQr(el.getAttribute("data-qr"), 10);
    });

    // Tampilkan isian nama rombongan bila jumlah orang > 1
    var jumlah = document.getElementById("jumlah_orang");
    var rombongan = document.getElementById("isian-rombongan");
    if (jumlah && rombongan) {
      var atur = function () { rombongan.hidden = !(parseInt(jumlah.value, 10) > 1); };
      jumlah.addEventListener("input", atur);
      atur();
    }

    // Isian otomatis tamu yang nomor HP-nya sudah pernah tercatat
    var hp = document.querySelector("[data-isi-otomatis]");
    if (hp) {
      var terakhir = "";
      var cek = function () {
        var nilai = hp.value.replace(/\D/g, "");
        if (nilai.length < 9 || nilai === terakhir) return;
        terakhir = nilai;
        kirimJSON(hp.getAttribute("data-isi-otomatis"), { no_hp: hp.value }).then(function (d) {
          if (!d || !d.ditemukan) return;
          ["nama_tamu", "instansi_hubungan", "jenis_tamu"].forEach(function (k) {
            var el = document.getElementById(k);
            if (el && !el.value) el.value = d[k];
          });
          var info = document.getElementById("info-otomatis");
          if (info) info.classList.add("tampil");
        }).catch(function () {});
      };
      hp.addEventListener("blur", cek);
      hp.addEventListener("input", function () { if (hp.value.replace(/\D/g, "").length >= 10) cek(); });
    }

    // Hitung mundur
    document.querySelectorAll("[data-hitung-mundur]").forEach(function (el) {
      var sisa = parseInt(el.getAttribute("data-hitung-mundur"), 10);
      var tik = function () {
        if (sisa <= 0) { el.textContent = "habis"; var f = el.closest("[data-saat-habis]"); if (f) location.reload(); return; }
        var m = Math.floor(sisa / 60), d = sisa % 60;
        el.textContent = m + ":" + (d < 10 ? "0" : "") + d;
        sisa -= 1;
      };
      tik(); setInterval(tik, 1000);
    });

    // Konfirmasi tombol berbahaya
    document.querySelectorAll("[data-konfirmasi]").forEach(function (el) {
      el.addEventListener("click", function (e) {
        if (!confirm(el.getAttribute("data-konfirmasi"))) e.preventDefault();
      });
    });
  });
})();
