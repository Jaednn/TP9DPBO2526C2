-- Database: mvp_kandidat_db
CREATE DATABASE IF NOT EXISTS `mvp_kandidat_db`;
USE `mvp_kandidat_db`;

CREATE TABLE `kandidat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `domisili` varchar(100) NOT NULL,
  `skorTes` int NOT NULL DEFAULT '0',
  `pengalamanTahun` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kandidat` (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) VALUES
(1, 'Raka Pratama', 'Backend Developer', 'Bandung', 92, 3),
(2, 'Sinta Maharani', 'UI/UX Designer', 'Jakarta', 88, 2),
(3, 'Dimas Nugroho', 'Data Analyst', 'Yogyakarta', 85, 1),
(4, 'Nadia Kusuma', 'Frontend Developer', 'Surabaya', 90, 2),
(5, 'Bagas Setiawan', 'QA Engineer', 'Bandung', 81, 1);

CREATE TABLE `lowongan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `departemen` varchar(100) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `kuota` int NOT NULL,
  `tanggalTutup` date NOT NULL,
  `status` enum('Dibuka','Ditutup') NOT NULL DEFAULT 'Dibuka',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `lowongan` (`id`, `judul`, `departemen`, `lokasi`, `kuota`, `tanggalTutup`, `status`) VALUES
(1, 'Software Engineer', 'Engineering', 'Bandung', 3, '2027-01-15', 'Dibuka'),
(2, 'Data Scientist', 'Data & Analytics', 'Jakarta', 2, '2027-02-01', 'Dibuka'),
(3, 'Product Manager', 'Product', 'Surabaya', 1, '2026-12-31', 'Dibuka'),
(4, 'UI/UX Designer', 'Design', 'Yogyakarta', 2, '2026-12-20', 'Ditutup'),
(5, 'DevOps Engineer', 'Infrastructure', 'Bandung', 1, '2027-03-10', 'Dibuka');
