<?php
/** Logika inti: validasi isian, status janji temu, QR, pemindaian, pencatatan kunjungan, SUS. */

// Perpindahan status sesuai Gambar 1.3.5 Diagram Status Janji Temu
const TRANSISI = [
    'diajukan' => ['disetujui', 'dijadwalkan_ulang', 'ditolak', 'dibatalkan'],
    'disetujui' => ['hadir', 'tidak_hadir', 'dibatalkan'],
    'dijadwalkan_ulang' => ['hadir', 'tidak_hadir'],
];

class StatusTidakValid extends Exception {}

function cek_transisi(array $janji, string $baru): void
{
    if (!in_array($baru, TRANSISI[$janji['status_janji']] ?? [], true)) {
        $lama = STATUS_JANJI[$janji['status_janji']] ?? $janji['status_janji'];
        throw new StatusTidakValid("Janji berstatus '$lama' tidak bisa diubah menjadi '$baru'.");
    }
}

// ------------------------------------------------------------------ validasi
function normalisasi_hp(?string $teks): string
{
    $a = preg_replace('/[^\d+]/', '', $teks ?? '');
    if (str_starts_with($a, '+62')) $a = '0' . substr($a, 3);
    elseif (str_starts_with($a, '62')) $a = '0' . substr($a, 2);
    return $a;
}

function hp_valid(string $no): bool { return (bool)preg_match('/^08\d{7,11}$/', $no); }

function potong(string $s, int $n): string { return mb_substr(trim($s), 0, $n); }

function isian_kosong(): array
{
    return ['nama_tamu' => '', 'no_hp' => '', 'instansi_hubungan' => '', 'jenis_tamu' => '', 'email' => '',
        'keperluan_id' => null, 'keterangan_keperluan' => '', 'jumlah_orang' => 1, 'nama_rombongan' => '',
        'pengguna_id' => null, 'persetujuan' => false];
}

/** Isian buku tamu / janji temu (Tabel 1.3.2). Mengembalikan [isian, kesalahan]. */
function isian_dari_form(array $f, bool $wajib_hp = true): array
{
    $angka = fn($n) => (isset($f[$n]) && preg_match('/^-?\d+$/', trim((string)$f[$n]))) ? (int)$f[$n] : null;
    $i = [
        'nama_tamu' => potong($f['nama_tamu'] ?? '', 100),
        'no_hp' => normalisasi_hp($f['no_hp'] ?? ''),
        'instansi_hubungan' => potong($f['instansi_hubungan'] ?? '', 150),
        'jenis_tamu' => trim($f['jenis_tamu'] ?? ''),
        'email' => potong($f['email'] ?? '', 120),
        'keperluan_id' => $angka('keperluan_id'),
        'keterangan_keperluan' => potong($f['keterangan_keperluan'] ?? '', 255),
        'jumlah_orang' => $angka('jumlah_orang') ?? 0,
        'nama_rombongan' => potong($f['nama_rombongan'] ?? '', 1000),
        'pengguna_id' => $angka('pengguna_id'),
        'persetujuan' => in_array($f['persetujuan'] ?? '', ['1', 'on', 'ya', 'true'], true),
    ];
    $k = [];
    if (mb_strlen($i['nama_tamu']) < 2) $k['nama_tamu'] = 'Nama tamu wajib diisi.';
    if (($wajib_hp || $i['no_hp'] !== '') && !hp_valid($i['no_hp']))
        $k['no_hp'] = 'Nomor HP wajib diisi dengan format yang benar, mis. 081234567890.';
    if (mb_strlen($i['instansi_hubungan']) < 2) $k['instansi_hubungan'] = 'Instansi atau hubungan dengan siswa wajib diisi.';
    if (!in_array($i['jenis_tamu'], JENIS_TAMU, true)) $k['jenis_tamu'] = 'Pilih jenis tamu.';
    if ($i['email'] !== '' && !preg_match('/^[^@\s]+@[^@\s]+\.[^@\s]+$/', $i['email'])) $k['email'] = 'Format surel tidak valid.';
    if (!$i['keperluan_id'] || !nilai('SELECT 1 FROM keperluan WHERE keperluan_id = ?', [$i['keperluan_id']]))
        $k['keperluan_id'] = 'Pilih keperluan kunjungan.';
    if ($i['jumlah_orang'] < 1 || $i['jumlah_orang'] > 50) $k['jumlah_orang'] = 'Jumlah orang minimal 1.';
    $pihak = $i['pengguna_id'] ? satu('SELECT bisa_dituju, aktif FROM pengguna WHERE pengguna_id = ?', [$i['pengguna_id']]) : null;
    if (!$pihak || !$pihak['bisa_dituju'] || !$pihak['aktif']) $k['pengguna_id'] = 'Pilih pihak yang dituju.';
    if (!$i['persetujuan']) $k['persetujuan'] = 'Centang pernyataan bahwa data diisi dengan benar.';
    return [$i, $k];
}

/** Cari tamu berdasarkan nomor HP (untuk isian otomatis) atau buat baru. Mengembalikan tamu_id. */
function tamu_dari_isian(array $i): int
{
    $tamu = $i['no_hp'] !== '' ? satu('SELECT tamu_id, email FROM tamu WHERE no_hp = ?', [$i['no_hp']]) : null;
    if ($tamu) {
        q('UPDATE tamu SET nama_tamu = ?, instansi_hubungan = ?, jenis_tamu = ?, email = ? WHERE tamu_id = ?',
            [$i['nama_tamu'], $i['instansi_hubungan'], $i['jenis_tamu'], $i['email'] !== '' ? $i['email'] : $tamu['email'], $tamu['tamu_id']]);
        return (int)$tamu['tamu_id'];
    }
    q('INSERT INTO tamu (nama_tamu, instansi_hubungan, jenis_tamu, no_hp, email) VALUES (?, ?, ?, ?, ?)',
        [$i['nama_tamu'], $i['instansi_hubungan'], $i['jenis_tamu'], $i['no_hp'] !== '' ? $i['no_hp'] : null,
            $i['email'] !== '' ? $i['email'] : null]);
    return (int)db()->lastInsertId();
}

function tamu_dikenal(string $no_hp): ?array
{
    $t = satu('SELECT nama_tamu, instansi_hubungan, jenis_tamu, email FROM tamu WHERE no_hp = ?', [normalisasi_hp($no_hp)]);
    if (!$t) return null;
    $t['email'] = $t['email'] ?? '';
    return $t;
}

// ------------------------------------------------------------------ ambil data dengan relasi
const SQL_KUNJUNGAN = 'SELECT k.*, t.nama_tamu, t.instansi_hubungan, t.jenis_tamu, t.no_hp, t.email AS tamu_email,
    kp.nama_keperluan, p.nama AS pihak_nama, p.email AS pihak_email, j.kode_janji
  FROM kunjungan_tamu k JOIN tamu t ON t.tamu_id = k.tamu_id
  LEFT JOIN keperluan kp ON kp.keperluan_id = k.keperluan_id
  LEFT JOIN pengguna p ON p.pengguna_id = k.pengguna_id
  LEFT JOIN janji_temu j ON j.janji_id = k.janji_id';

const SQL_JANJI = 'SELECT j.*, t.nama_tamu, t.instansi_hubungan, t.jenis_tamu, t.no_hp, t.email AS tamu_email,
    kp.nama_keperluan, p.nama AS pihak_nama, p.jabatan AS pihak_jabatan, p.email AS pihak_email
  FROM janji_temu j JOIN tamu t ON t.tamu_id = j.tamu_id
  JOIN keperluan kp ON kp.keperluan_id = j.keperluan_id
  JOIN pengguna p ON p.pengguna_id = j.pengguna_id';

function ambil_kunjungan(int $id): ?array { return satu(SQL_KUNJUNGAN . ' WHERE k.kunjungan_id = ?', [$id]); }
function ambil_janji(int $id): ?array { return satu(SQL_JANJI . ' WHERE j.janji_id = ?', [$id]); }
function ambil_janji_kode(string $kode): ?array { return satu(SQL_JANJI . ' WHERE j.kode_janji = ?', [$kode]); }

function punya_qr(array $j): bool
{
    return in_array($j['status_janji'], ['disetujui', 'dijadwalkan_ulang'], true) && !empty($j['token_qr']);
}

// ------------------------------------------------------------------ kunjungan
function catat_kunjungan(array $i, string $cara): int
{
    $kini = time();
    $tamu_id = tamu_dari_isian($i);
    q('INSERT INTO kunjungan_tamu (tamu_id, keperluan_id, pengguna_id, tanggal, jam_datang, cara_catat, jumlah_orang,
         nama_rombongan, keterangan_keperluan, hasil_saran) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$tamu_id, $i['keperluan_id'], $i['pengguna_id'], date('Y-m-d', $kini), date('H:i:s', $kini), $cara,
            $i['jumlah_orang'], $i['nama_rombongan'], $i['keterangan_keperluan'], '']);
    $id = (int)db()->lastInsertId();
    beri_tahu_kedatangan(ambil_kunjungan($id));
    return $id;
}

function beri_tahu_kedatangan(array $k): void
{
    if (!$k['pengguna_id']) return;
    $romb = $k['jumlah_orang'] > 1 ? " (rombongan {$k['jumlah_orang']} orang)" : '';
    kirim_surel($k['pihak_email'], "Tamu Anda sudah datang: {$k['nama_tamu']}",
        "Yth. {$k['pihak_nama']},\n\n{$k['nama_tamu']} dari {$k['instansi_hubungan']}$romb sudah tiba di meja Tata Usaha pukul "
        . fmt_jam($k['jam_datang']) . ".\nKeperluan: " . ($k['nama_keperluan'] ?: '-')
        . ($k['keterangan_keperluan'] ? ' — ' . $k['keterangan_keperluan'] : '') . "\n\nBuku Tamu Digital " . NAMA_SEKOLAH);
}

// ------------------------------------------------------------------ janji temu
function kode_janji_baru(): string
{
    $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    do {
        $kode = 'JT-';
        for ($x = 0; $x < 6; $x++) $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
    } while (nilai('SELECT 1 FROM janji_temu WHERE kode_janji = ?', [$kode]));
    return $kode;
}

function token_janji_baru(): string { return rtrim(strtr(base64_encode(random_bytes(24)), '+/', '-_'), '='); }

function ajukan_janji(array $i, string $waktu): array
{
    $tamu_id = tamu_dari_isian($i);
    $kode = kode_janji_baru();
    q('INSERT INTO janji_temu (kode_janji, tamu_id, pengguna_id, keperluan_id, waktu_janji, jumlah_orang, status_janji,
         keterangan_keperluan, nama_rombongan, catatan_tanggapan, dibuat_pada) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$kode, $tamu_id, $i['pengguna_id'], $i['keperluan_id'], $waktu, $i['jumlah_orang'], 'diajukan',
            $i['keterangan_keperluan'], $i['nama_rombongan'], '', sekarang()]);
    $j = ambil_janji_kode($kode);
    kirim_surel($j['pihak_email'], "Permintaan janji temu baru dari {$j['nama_tamu']}",
        "Yth. {$j['pihak_nama']},\n\n{$j['nama_tamu']} ({$j['instansi_hubungan']}) mengajukan janji temu pada " . fmt_waktu($waktu)
        . ".\nKeperluan: {$j['nama_keperluan']}" . ($j['keterangan_keperluan'] ? ' — ' . $j['keterangan_keperluan'] : '')
        . "\n\nSilakan masuk ke halaman guru untuk menyetujui, menjadwalkan ulang, atau menolak.");
    return $j;
}

/** Mengembalikan [waktu 'Y-m-d H:i:s' | null, pesan galat]. */
function validasi_waktu_janji(?string $teks): array
{
    $teks = trim($teks ?? '');
    $dt = DateTime::createFromFormat('!Y-m-d\TH:i', $teks);
    if (!$dt || $dt->format('Y-m-d\TH:i') !== $teks) return [null, 'Pilih tanggal dan jam kedatangan.'];
    $waktu = $dt->format('Y-m-d H:i:s');
    if ($waktu <= sekarang()) return [null, 'Waktu janji harus setelah waktu sekarang.'];
    if (!waktu_janji_valid($waktu))
        return [null, 'Waktu janji harus pada hari layanan (Senin–Sabtu) pukul ' . JAM_LAYANAN_MULAI . '–' . JAM_LAYANAN_SELESAI . ' WITA.'];
    return [$waktu, ''];
}

/** QR berlaku pada tanggal janji, mulai 60 menit sebelum jam janji sampai jam layanan berakhir. */
function data_token(string $waktu_janji): array
{
    $ts = strtotime($waktu_janji);
    return [
        'token_qr' => token_janji_baru(),
        'berlaku_mulai' => date('Y-m-d H:i:s', $ts - QR_JANJI_MULAI_SEBELUM_MENIT * 60),
        'berlaku_sampai' => date('Y-m-d', $ts) . ' ' . JAM_LAYANAN_SELESAI . ':00',
    ];
}

function surel_ke_tamu(array $j, string $subjek, string $isi): void
{
    kirim_surel($j['tamu_email'], $subjek, "Yth. {$j['nama_tamu']},\n\n$isi\n\nKode janji: {$j['kode_janji']}\n"
        . 'Cek status & QR konfirmasi: ' . url_penuh('/janji/cek', ['kode' => $j['kode_janji']])
        . "\n(masukkan kode janji dan nomor HP Anda)\n\n" . NAMA_SEKOLAH);
}

function tanggapi_janji(array $j, array $p, string $aksi, string $catatan = '', ?string $waktu_baru = null): void
{
    if ((int)$j['pengguna_id'] !== (int)$p['pengguna_id']) throw new StatusTidakValid('Hanya pihak yang dituju yang bisa menanggapi janji ini.');
    $catatan = potong($catatan, 255);
    if ($aksi === 'setujui') {
        cek_transisi($j, 'disetujui');
        $t = data_token($j['waktu_janji']);
        q("UPDATE janji_temu SET status_janji = 'disetujui', catatan_tanggapan = ?, token_qr = ?, berlaku_mulai = ?,
             berlaku_sampai = ?, dipakai_pada = NULL WHERE janji_id = ?",
            [$catatan, $t['token_qr'], $t['berlaku_mulai'], $t['berlaku_sampai'], $j['janji_id']]);
        surel_ke_tamu($j, 'Janji temu Anda disetujui', "Janji temu dengan {$p['nama']} pada " . fmt_waktu($j['waktu_janji'])
            . ' telah disetujui. Tunjukkan QR konfirmasi di meja Tata Usaha saat datang.');
    } elseif ($aksi === 'jadwal-ulang') {
        cek_transisi($j, 'dijadwalkan_ulang');
        $t = data_token($waktu_baru);
        q("UPDATE janji_temu SET status_janji = 'dijadwalkan_ulang', waktu_janji = ?, catatan_tanggapan = ?, token_qr = ?,
             berlaku_mulai = ?, berlaku_sampai = ?, dipakai_pada = NULL WHERE janji_id = ?",
            [$waktu_baru, $catatan, $t['token_qr'], $t['berlaku_mulai'], $t['berlaku_sampai'], $j['janji_id']]);
        surel_ke_tamu($j, 'Janji temu Anda dijadwalkan ulang', "{$p['nama']} mengusulkan waktu baru: " . fmt_waktu($waktu_baru) . '.'
            . ($catatan ? " Catatan: $catatan" : '') . ' QR konfirmasi berlaku untuk waktu baru ini.');
    } elseif ($aksi === 'tolak') {
        cek_transisi($j, 'ditolak');
        q("UPDATE janji_temu SET status_janji = 'ditolak', catatan_tanggapan = ?, token_qr = NULL WHERE janji_id = ?",
            [$catatan, $j['janji_id']]);
        surel_ke_tamu($j, 'Janji temu Anda tidak dapat dipenuhi', "Mohon maaf, janji temu dengan {$p['nama']} pada "
            . fmt_waktu($j['waktu_janji']) . ' tidak dapat dipenuhi.' . ($catatan ? " Alasan: $catatan" : ''));
    }
}

function batalkan_janji(array $j): void
{
    cek_transisi($j, 'dibatalkan');
    q("UPDATE janji_temu SET status_janji = 'dibatalkan', token_qr = NULL WHERE janji_id = ?", [$j['janji_id']]);
    kirim_surel($j['pihak_email'], "Janji temu dibatalkan oleh tamu: {$j['nama_tamu']}",
        "Janji temu {$j['kode_janji']} pada " . fmt_waktu($j['waktu_janji']) . ' dibatalkan oleh tamu.');
}

/** Janji yang sampai akhir hari layanan tidak dipindai menjadi 'tidak hadir'. */
function tandai_tidak_hadir(): int
{
    return q("UPDATE janji_temu SET status_janji = 'tidak_hadir'
              WHERE status_janji IN ('disetujui', 'dijadwalkan_ulang') AND berlaku_sampai < ?", [sekarang()])->rowCount();
}

/** Alur pemeriksaan QR (Gambar 1.3.6). Mengembalikan ['sah', 'pesan', 'janji', 'jam']. */
function pindai_qr_janji(string $token, array $petugas): array
{
    $kini = sekarang();
    $token = trim($token);
    $nama = $petugas['username'] ?? '-';
    $tolak = function (string $alasan, ?array $j = null) use ($nama) {
        catat_pindai('DITOLAK', 'janji_temu', $alasan, $nama, $j['kode_janji'] ?? '-');
        return ['sah' => false, 'pesan' => $alasan, 'janji' => $j, 'jam' => null];
    };
    if (str_contains($token, '/bt/') || str_contains($token, 'r=%2Fbt%2F'))
        return $tolak('Ini QR buku tamu dari layar TU, bukan QR konfirmasi janji temu.');
    $j = $token !== '' ? satu(SQL_JANJI . ' WHERE j.token_qr = ?', [$token]) : null;
    if (!$j) return $tolak('QR tidak dikenali.');
    $label = STATUS_JANJI[$j['status_janji']];
    if (in_array($j['status_janji'], ['ditolak', 'dibatalkan'], true)) return $tolak('Janji temu sudah ' . mb_strtolower($label) . '.', $j);
    if ($j['status_janji'] === 'hadir' || $j['dipakai_pada']) return $tolak('QR sudah pernah dipakai pada ' . fmt_waktu($j['dipakai_pada']) . '.', $j);
    if ($j['status_janji'] === 'tidak_hadir') return $tolak('QR sudah kedaluwarsa (janji berstatus tidak hadir).', $j);
    if (!in_array($j['status_janji'], ['disetujui', 'dijadwalkan_ulang'], true)) return $tolak('Janji temu belum disetujui.', $j);
    if ($kini < $j['berlaku_mulai']) return $tolak('QR belum berlaku. Berlaku mulai ' . fmt_waktu($j['berlaku_mulai']) . '.', $j);
    if ($kini > $j['berlaku_sampai']) return $tolak('QR sudah kedaluwarsa.', $j);

    $pdo = db();
    $pdo->beginTransaction();
    $ubah = q("UPDATE janji_temu SET status_janji = 'hadir', dipakai_pada = ? WHERE janji_id = ? AND dipakai_pada IS NULL
               AND status_janji IN ('disetujui', 'dijadwalkan_ulang')", [$kini, $j['janji_id']])->rowCount();
    if (!$ubah) {
        $pdo->rollBack();
        return $tolak('QR sudah pernah dipakai.', $j);
    }
    q('INSERT INTO kunjungan_tamu (tamu_id, keperluan_id, pengguna_id, janji_id, tanggal, jam_datang, cara_catat,
         jumlah_orang, nama_rombongan, keterangan_keperluan, hasil_saran) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$j['tamu_id'], $j['keperluan_id'], $j['pengguna_id'], $j['janji_id'], substr($kini, 0, 10), substr($kini, 11),
            'qr_janji_temu', $j['jumlah_orang'], $j['nama_rombongan'], $j['keterangan_keperluan'], '']);
    $kid = (int)$pdo->lastInsertId();
    $pdo->commit();
    catat_pindai('DITERIMA', 'janji_temu', 'Kedatangan tercatat', $nama, $j['kode_janji']);
    beri_tahu_kedatangan(ambil_kunjungan($kid));
    $j['status_janji'] = 'hadir';
    return ['sah' => true, 'pesan' => 'Kedatangan tercatat.', 'janji' => $j, 'jam' => fmt_jam($kini)];
}

// ------------------------------------------------------------------ QR layar TU
// Token = periode.HMAC-SHA256(SECRET_KEY, periode), berganti tiap PERIODE_QR_LAYAR_MENIT.
// Token periode sebelumnya masih diterima; yang lebih lama (mis. dari foto) ditolak.
function detik_periode(): int { return PERIODE_QR_LAYAR_MENIT * 60; }
function periode_sekarang(): int { return intdiv(time(), detik_periode()); }
function sisa_detik_periode(): int { return detik_periode() - (time() % detik_periode()); }
function tanda_tangan(int $periode): string { return substr(hash_hmac('sha256', "buku-tamu-layar:$periode", SECRET_KEY), 0, 24); }
function token_layar(): string { $p = periode_sekarang(); return $p . '.' . tanda_tangan($p); }

function cek_token_layar(string $token): array
{
    $bg = explode('.', $token, 2);
    if (count($bg) !== 2 || !preg_match('/^\d+$/', $bg[0])) return [false, 'QR tidak dikenali.'];
    $periode = (int)$bg[0];
    if (!hash_equals(tanda_tangan($periode), $bg[1])) return [false, 'QR tidak dikenali.'];
    $kini = periode_sekarang();
    if ($periode > $kini) return [false, 'QR tidak dikenali.'];
    if ($kini - $periode > 1) return [false, 'QR sudah berganti. Silakan pindai QR terbaru di layar meja Tata Usaha.'];
    return [true, 'OK'];
}

function sesi_buku_tamu_sah(): bool
{
    $m = $_SESSION['bt_mulai'] ?? 0;
    return $m && (time() - $m) <= BATAS_ISI_BUKU_TAMU_MENIT * 60;
}

function daftar_pihak(): array
{
    return semua('SELECT * FROM pengguna WHERE bisa_dituju = 1 AND aktif = 1 ORDER BY peran DESC, nama');
}

function daftar_keperluan(): array { return semua('SELECT * FROM keperluan ORDER BY keperluan_id'); }

// ------------------------------------------------------------------ SUS (Brooke, 1996)
const SUS_PERTANYAAN = [
    'Saya rasa saya akan sering menggunakan sistem ini.',
    'Saya merasa sistem ini terlalu rumit untuk digunakan.',
    'Saya merasa sistem ini mudah digunakan.',
    'Saya merasa butuh bantuan orang teknis agar bisa menggunakan sistem ini.',
    'Saya merasa fitur-fitur pada sistem ini berjalan dengan baik dan terpadu.',
    'Saya merasa ada banyak hal yang tidak konsisten pada sistem ini.',
    'Saya rasa kebanyakan orang akan cepat belajar menggunakan sistem ini.',
    'Saya merasa sistem ini membingungkan.',
    'Saya merasa percaya diri saat menggunakan sistem ini.',
    'Saya perlu mempelajari banyak hal sebelum bisa menggunakan sistem ini.',
];
const SUS_RESPONDEN = ['tamu' => 'Tamu', 'guru' => 'Guru / tenaga kependidikan', 'tata_usaha' => 'Petugas tata usaha'];

function sus_skor(array $jawaban): float
{
    $t = 0;
    foreach (array_values($jawaban) as $i => $x) $t += $i % 2 === 0 ? $x - 1 : 5 - $x;
    return $t * 2.5;
}

function sus_kategori(float $s): string
{
    // Bangor, Kortum & Miller (2009)
    if ($s >= 85) return 'Sangat baik';
    if ($s >= 72) return 'Baik';
    if ($s >= 68) return 'Cukup (di atas rata-rata)';
    if ($s >= 51) return 'Kurang';
    return 'Buruk';
}

function sus_simpan(string $responden, array $jawaban): float
{
    $skor = sus_skor($jawaban);
    $path = STORAGE . '/sus.csv';
    $baru = !is_file($path);
    $f = fopen($path, 'a');
    flock($f, LOCK_EX);
    if ($baru) fputcsv($f, array_merge(['waktu', 'responden'], array_map(fn($i) => "q$i", range(1, 10)), ['skor']));
    fputcsv($f, array_merge([sekarang(), $responden], $jawaban, [$skor]));
    flock($f, LOCK_UN);
    fclose($f);
    return $skor;
}

function sus_rekap(): array
{
    $path = STORAGE . '/sus.csv';
    $data = [];
    if (is_file($path) && ($f = fopen($path, 'r'))) {
        $kepala = fgetcsv($f);
        while (($b = fgetcsv($f)) !== false) if ($kepala && count($b) === count($kepala)) $data[] = array_combine($kepala, $b);
        fclose($f);
    }
    $rata = fn(array $xs) => $xs ? round(array_sum($xs) / count($xs), 1) : null;
    $per = [];
    foreach (SUS_RESPONDEN as $kunci => $label) {
        $s = array_map(fn($r) => (float)$r['skor'], array_filter($data, fn($r) => $r['responden'] === $kunci));
        $per[$kunci] = ['label' => $label, 'n' => count($s), 'rata' => $rata($s)];
    }
    $semua = array_map(fn($r) => (float)$r['skor'], $data);
    $r = $rata($semua);
    return ['n' => count($semua), 'rata' => $r, 'per' => $per, 'kategori' => $r !== null ? sus_kategori($r) : '-',
        'data' => array_slice(array_reverse($data), 0, 50)];
}
