CREATE DATABASE IF NOT EXISTS db_spp_ujikom;
USE db_spp_ujikom;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS tabel_pembayaran;
DROP TABLE IF EXISTS tabel_cek_pembayaran;
DROP TABLE IF EXISTS tabel_siswa;
DROP TABLE IF EXISTS tabel_kelas;
DROP TABLE IF EXISTS tabel_petugas;
DROP TABLE IF EXISTS tabel_spp;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE tabel_spp (
  id_spp varchar(11) NOT NULL,
  tahun int(11) NOT NULL,
  nominal varchar(40) NOT NULL,
  PRIMARY KEY (id_spp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tabel_petugas (
  id_petugas varchar(11) NOT NULL,
  username varchar(25) NOT NULL,
  password varchar(32) NOT NULL,
  nama_petugas varchar(35) NOT NULL,
  level enum('admin','petugas','siswa') NOT NULL,
  PRIMARY KEY (id_petugas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tabel_kelas (
  id_kelas varchar(11) NOT NULL,
  nama_kelas varchar(10) NOT NULL,
  kompetensi_keahlian varchar(50) NOT NULL,
  PRIMARY KEY (id_kelas),
  KEY idx_nama_kelas (nama_kelas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tabel_siswa (
  nisn varchar(10) NOT NULL,
  nis varchar(8) NOT NULL,
  nama varchar(50) NOT NULL,
  id_kelas varchar(11) NOT NULL,
  nama_kelas varchar(10) NOT NULL,
  alamat text NOT NULL,
  no_telp varchar(13) NOT NULL,
  id_spp varchar(40) NOT NULL,
  PRIMARY KEY (nisn),
  KEY idx_id_kelas (id_kelas),
  KEY idx_nama_kelas_siswa (nama_kelas),
  KEY idx_nama_siswa (nama),
  KEY idx_no_telp_siswa (no_telp),
  CONSTRAINT rel_kelas_siswa_id FOREIGN KEY (id_kelas) REFERENCES tabel_kelas(id_kelas),
  CONSTRAINT rel_kelas_siswa_nama FOREIGN KEY (nama_kelas) REFERENCES tabel_kelas(nama_kelas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tabel_cek_pembayaran (
  nisn varchar(10) NOT NULL,
  tgl_terakhir_bayar date NOT NULL,
  tgl_sekarang date NOT NULL,
  status_pembayaran enum('Belum Lunas','Sudah Lunas') NOT NULL,
  jumlah_bulan varchar(5) NOT NULL,
  nama varchar(50) NOT NULL,
  no_telp varchar(13) NOT NULL,
  KEY idx_cek_nisn (nisn),
  KEY idx_cek_nama (nama),
  KEY idx_cek_no_telp (no_telp),
  CONSTRAINT rel_cek_siswa_nisn FOREIGN KEY (nisn) REFERENCES tabel_siswa(nisn),
  CONSTRAINT rel_cek_siswa_nama FOREIGN KEY (nama) REFERENCES tabel_siswa(nama),
  CONSTRAINT rel_cek_siswa_telp FOREIGN KEY (no_telp) REFERENCES tabel_siswa(no_telp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tabel_pembayaran (
  id_pembayaran varchar(11) NOT NULL,
  status enum('Belum Lunas','Sudah Lunas') NOT NULL,
  nisn varchar(10) NOT NULL,
  tgl_bayar date NOT NULL,
  tgl_terakhir_bayar date NOT NULL,
  batas_pembayaran date NOT NULL,
  jumlah_bulan varchar(10) NOT NULL,
  id_spp varchar(40) NOT NULL,
  nominal_bayar varchar(100) NOT NULL,
  jumlah_bayar varchar(40) NOT NULL,
  kembalian varchar(100) NOT NULL,
  PRIMARY KEY (id_pembayaran),
  KEY idx_bayar_nisn (nisn),
  CONSTRAINT rel_pembayaran_siswa_nisn FOREIGN KEY (nisn) REFERENCES tabel_siswa(nisn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tabel_spp VALUES
('SPP001',2024,'300000'),
('SPP002',2025,'350000'),
('SPP003',2026,'400000'),
('SPP004',2027,'450000'),
('SPP005',2028,'500000');

INSERT INTO tabel_petugas VALUES
('P001','admin','admin','Administrator','admin'),
('P002','petugas','petugas','Petugas SPP','petugas'),
('P003','dina','123','Dina','petugas'),
('P004','rani','123','Rani','petugas'),
('P005','budi','123','Budi','petugas');

INSERT INTO tabel_kelas VALUES
('K001','X RPL','Rekayasa Perangkat Lunak'),
('K002','XI RPL','Rekayasa Perangkat Lunak'),
('K003','XII RPL','Rekayasa Perangkat Lunak'),
('K004','X TKJ','Teknik Komputer Jaringan'),
('K005','XI TKJ','Teknik Komputer Jaringan');

INSERT INTO tabel_siswa VALUES
('1000000001','2024001','Aulia Rahma','K001','X RPL','Tangerang','081234567001','SPP001'),
('1000000002','2024002','Bima Saputra','K001','X RPL','Tangerang','081234567002','SPP001'),
('1000000003','2024003','Citra Lestari','K002','XI RPL','Tangerang','081234567003','SPP002'),
('1000000004','2024004','Doni Pratama','K002','XI RPL','Tangerang','081234567004','SPP002'),
('1000000005','2024005','Eka Putri','K003','XII RPL','Tangerang','081234567005','SPP003');

INSERT INTO tabel_cek_pembayaran VALUES
('1000000001','2026-05-24','2026-05-25','Sudah Lunas','1','Aulia Rahma','081234567001'),
('1000000002','2026-04-24','2026-05-25','Belum Lunas','1','Bima Saputra','081234567002');

INSERT INTO tabel_pembayaran VALUES
('BYR001','Sudah Lunas','1000000001','2026-05-24','2026-05-24','2026-05-31','1','SPP001','300000','300000','0'),
('BYR002','Belum Lunas','1000000002','2026-05-24','2026-04-24','2026-05-31','1','SPP001','300000','0','0');
