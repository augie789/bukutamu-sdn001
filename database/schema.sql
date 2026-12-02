-- Buku Tamu Digital SDN 001 Loa Janan Ilir — skema basis data (5 tabel) + akun awal + kategori keperluan
-- Data kunjungan lama (data pribadi tamu) TIDAK disertakan di repositori ini.
-- Impor data lama melalui menu Tata Usaha > Impor Data.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS kunjungan_tamu, janji_temu, keperluan, tamu, pengguna;

CREATE TABLE pengguna (
  pengguna_id INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100) NOT NULL DEFAULT '',
  peran VARCHAR(20) NOT NULL DEFAULT 'guru',
  email VARCHAR(120) NULL,
  bisa_dituju TINYINT(1) NOT NULL DEFAULT 1,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (pengguna_id),
  UNIQUE KEY ix_pengguna_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tamu (
  tamu_id INT NOT NULL AUTO_INCREMENT,
  nama_tamu VARCHAR(100) NOT NULL,
  instansi_hubungan VARCHAR(150) NOT NULL DEFAULT '',
  jenis_tamu VARCHAR(50) NOT NULL DEFAULT 'Lainnya',
  no_hp VARCHAR(20) NULL,
  email VARCHAR(120) NULL,
  PRIMARY KEY (tamu_id),
  UNIQUE KEY ix_tamu_no_hp (no_hp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE keperluan (
  keperluan_id INT NOT NULL AUTO_INCREMENT,
  nama_keperluan VARCHAR(100) NOT NULL,
  PRIMARY KEY (keperluan_id),
  UNIQUE KEY uq_nama_keperluan (nama_keperluan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE janji_temu (
  janji_id INT NOT NULL AUTO_INCREMENT,
  kode_janji VARCHAR(12) NOT NULL,
  tamu_id INT NOT NULL,
  pengguna_id INT NOT NULL,
  keperluan_id INT NOT NULL,
  waktu_janji DATETIME NOT NULL,
  jumlah_orang INT NOT NULL DEFAULT 1,
  status_janji VARCHAR(20) NOT NULL DEFAULT 'diajukan',
  token_qr VARCHAR(64) NULL,
  berlaku_mulai DATETIME NULL,
  berlaku_sampai DATETIME NULL,
  dipakai_pada DATETIME NULL,
  keterangan_keperluan VARCHAR(255) NULL DEFAULT '',
  nama_rombongan TEXT NULL,
  catatan_tanggapan VARCHAR(255) NULL DEFAULT '',
  dibuat_pada DATETIME NULL,
  PRIMARY KEY (janji_id),
  UNIQUE KEY ix_janji_temu_kode_janji (kode_janji),
  UNIQUE KEY ix_janji_temu_token_qr (token_qr),
  KEY ix_janji_temu_status_janji (status_janji),
  CONSTRAINT fk_janji_tamu FOREIGN KEY (tamu_id) REFERENCES tamu (tamu_id),
  CONSTRAINT fk_janji_pengguna FOREIGN KEY (pengguna_id) REFERENCES pengguna (pengguna_id),
  CONSTRAINT fk_janji_keperluan FOREIGN KEY (keperluan_id) REFERENCES keperluan (keperluan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kunjungan_tamu (
  kunjungan_id INT NOT NULL AUTO_INCREMENT,
  tamu_id INT NOT NULL,
  keperluan_id INT NULL,
  pengguna_id INT NULL,
  janji_id INT NULL,
  tanggal DATE NULL,
  jam_datang TIME NULL,
  cara_catat VARCHAR(20) NOT NULL,
  jumlah_orang INT NOT NULL DEFAULT 1,
  nama_rombongan TEXT NULL,
  keterangan_keperluan VARCHAR(255) NULL DEFAULT '',
  hasil_saran TEXT NULL,
  kelompok_kunjungan VARCHAR(50) NULL,
  hari_tertulis VARCHAR(10) NULL,
  PRIMARY KEY (kunjungan_id),
  KEY ix_kunjungan_tamu_tanggal (tanggal),
  KEY ix_kunjungan_pengguna (pengguna_id),
  CONSTRAINT fk_kunjungan_tamu FOREIGN KEY (tamu_id) REFERENCES tamu (tamu_id),
  CONSTRAINT fk_kunjungan_keperluan FOREIGN KEY (keperluan_id) REFERENCES keperluan (keperluan_id),
  CONSTRAINT fk_kunjungan_pengguna FOREIGN KEY (pengguna_id) REFERENCES pengguna (pengguna_id),
  CONSTRAINT fk_kunjungan_janji FOREIGN KEY (janji_id) REFERENCES janji_temu (janji_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- pengguna: 21 baris
INSERT INTO pengguna (pengguna_id, username, password_hash, nama, jabatan, peran, email, bisa_dituju, aktif) VALUES
(1, 'kepsek', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Kepala Sekolah', 'Kepala Sekolah', 'kepala_sekolah', NULL, 1, 1),
(2, 'walikelas1a', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 1A', 'Wali kelas', 'guru', NULL, 1, 1),
(3, 'walikelas1b', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 1B', 'Wali kelas', 'guru', NULL, 1, 1),
(4, 'walikelas2a', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 2A', 'Wali kelas', 'guru', NULL, 1, 1),
(5, 'walikelas2b', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 2B', 'Wali kelas', 'guru', NULL, 1, 1),
(6, 'walikelas3a', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 3A', 'Wali kelas', 'guru', NULL, 1, 1),
(7, 'walikelas3b', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 3B', 'Wali kelas', 'guru', NULL, 1, 1),
(8, 'walikelas4a', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 4A', 'Wali kelas', 'guru', NULL, 1, 1),
(9, 'walikelas4b', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 4B', 'Wali kelas', 'guru', NULL, 1, 1),
(10, 'walikelas5a', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 5A', 'Wali kelas', 'guru', NULL, 1, 1),
(11, 'walikelas5b', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 5B', 'Wali kelas', 'guru', NULL, 1, 1),
(12, 'walikelas6', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Wali Kelas 6', 'Wali kelas', 'guru', NULL, 1, 1),
(13, 'pjok1', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Guru PJOK 1', 'Guru PJOK', 'guru', NULL, 1, 1),
(14, 'pjok2', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Guru PJOK 2', 'Guru PJOK', 'guru', NULL, 1, 1),
(15, 'agama1', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Guru Agama 1', 'Guru Agama', 'guru', NULL, 1, 1),
(16, 'agama2', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Guru Agama 2', 'Guru Agama', 'guru', NULL, 1, 1),
(17, 'tu1', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Petugas TU 1', 'Tata Usaha', 'tata_usaha', NULL, 1, 1),
(18, 'tu2', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Petugas TU 2', 'Tata Usaha', 'tata_usaha', NULL, 1, 1),
(19, 'perpus', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Petugas Perpustakaan', 'Perpustakaan', 'guru', NULL, 1, 1),
(20, 'satpam', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Satpam', 'Satpam', 'guru', NULL, 0, 1),
(21, 'penjaga', '$2y$10$7mTUy4Eu0qL82z6gDj179ebb8PcemGNa20V3Md0x7TxcfiB3UBd72', 'Penjaga Sekolah', 'Penjaga Sekolah', 'guru', NULL, 0, 1);

-- keperluan: 6 baris
INSERT INTO keperluan (keperluan_id, nama_keperluan) VALUES
(1, 'Sosialisasi/promosi'),
(2, 'Layanan kesehatan'),
(3, 'Observasi/penelitian'),
(4, 'Silaturahmi/koordinasi'),
(5, 'Monitoring/pembinaan'),
(6, 'Administrasi dan aset');

SET FOREIGN_KEY_CHECKS = 1;
