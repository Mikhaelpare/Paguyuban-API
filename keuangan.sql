-- Script Database Keuangan

CREATE TABLE IF NOT EXISTS `iuran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `bulan` varchar(50) NOT NULL,
  `kas` double NOT NULL DEFAULT '0',
  `konsumsi` double NOT NULL DEFAULT '0',
  `pendidikan` double NOT NULL DEFAULT '0',
  `sosial` double NOT NULL DEFAULT '0',
  `catatan` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pengeluaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `pos` varchar(50) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah` double NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pinjaman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `pokok_awal` double NOT NULL DEFAULT '0',
  `sisa_pokok` double NOT NULL DEFAULT '0',
  `tanggal` date NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `batas_bulan` int(11) NOT NULL DEFAULT '1',
  `catatan` text,
  `status` varchar(50) NOT NULL DEFAULT 'aktif',
  `total_bunga` double NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `angsuran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pinjaman_id` int(11) NOT NULL,
  `peminjam` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `modal` double NOT NULL DEFAULT '0',
  `bunga` double NOT NULL DEFAULT '0',
  `catatan` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `arisan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `periode` varchar(255) NOT NULL,
  `jumlah` double NOT NULL DEFAULT '0',
  `status` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `biaya_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `jenis` varchar(100) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah` double NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `titipan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` double NOT NULL DEFAULT '0',
  `status` varchar(50) NOT NULL,
  `keterangan` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
