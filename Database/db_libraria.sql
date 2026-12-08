-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Des 2026 pada 15.50
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_libraria`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_laporan_peminjaman` (IN `p_tanggal_mulai` DATE, IN `p_tanggal_selesai` DATE)   BEGIN
    SELECT
        l.loan_code,
        m.member_code,
        m.name AS nama_anggota,
        b.title AS judul_buku,
        ld.quantity,
        ld.returned_quantity,
        l.loan_date,
        l.due_date,
        l.status AS status_peminjaman
    FROM loans l
    INNER JOIN members m ON l.member_id = m.id
    INNER JOIN loan_details ld ON l.id = ld.loan_id
    INNER JOIN books b ON ld.book_id = b.id
    WHERE l.loan_date BETWEEN p_tanggal_mulai
                          AND p_tanggal_selesai
    ORDER BY l.loan_date DESC;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_laporan_pengembalian` (IN `p_tanggal_mulai` DATE, IN `p_tanggal_selesai` DATE)   BEGIN
    SELECT
        r.return_code,
        r.return_date,
        m.member_code,
        m.name AS nama_anggota,
        b.title AS judul_buku,
        rd.quantity AS jumlah_dikembalikan
    FROM returns r
    INNER JOIN return_details rd ON r.id = rd.return_id
    INNER JOIN loan_details ld ON rd.loan_detail_id = ld.id
    INNER JOIN loans l ON ld.loan_id = l.id
    INNER JOIN members m ON l.member_id = m.id
    INNER JOIN books b ON ld.book_id = b.id
    WHERE DATE(r.return_date) BETWEEN p_tanggal_mulai
                                  AND p_tanggal_selesai
    ORDER BY r.return_date DESC;
END$$

--
-- Fungsi
--
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_total_stok_tersedia` () RETURNS INT(11) DETERMINISTIC READS SQL DATA BEGIN
    DECLARE total INT;

    SELECT COALESCE(SUM(available_stock), 0)
    INTO total
    FROM books
    WHERE status = 'active';

    RETURN total;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `created_at`) VALUES
(1, 2, 'Peminjaman', 'Petugas membuat transaksi peminjaman LBR-20261207221203-063EBA untuk anggota Siti Rahma', '2026-12-07 22:12:03'),
(2, 2, 'Pengembalian', 'Petugas memproses pengembalian RET-20261207221257-DBF322 untuk peminjaman LBR-20261207221203-063EBA', '2026-12-07 22:12:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `authors`
--

CREATE TABLE `authors` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `biography` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `authors`
--

INSERT INTO `authors` (`id`, `name`, `biography`, `created_at`, `updated_at`) VALUES
(1, 'Tere Liye', 'Penulis novel Indonesia.', NULL, NULL),
(2, 'Andrea Hirata', 'Penulis novel Laskar Pelangi.', NULL, '2026-12-07 17:34:41'),
(3, 'James Clear', 'Penulis buku Atomic Habits.', NULL, NULL),
(4, 'Henry Manampiring', 'Penulis buku Filosofi Teras.', NULL, NULL),
(5, 'Dee Lestari', 'Penulis dan musisi Indonesia.', NULL, NULL),
(6, 'Pramoedya Ananta Toer', 'Sastrawan Indonesia.', NULL, NULL),
(7, 'Stephen R. Covey', 'Penulis buku pengembangan diri.', NULL, NULL),
(8, 'J. K. Rowling', 'Penulis seri Harry Potter.', NULL, NULL),
(9, 'Fithyaa', 'Penulis dan pengembang LIBRARIA', '2026-12-07 17:21:53', '2026-12-07 17:34:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `id` int(11) UNSIGNED NOT NULL,
  `category_id` int(11) UNSIGNED NOT NULL,
  `publisher_id` int(11) UNSIGNED NOT NULL,
  `isbn` varchar(30) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `publication_year` smallint(5) UNSIGNED DEFAULT NULL,
  `total_stock` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `available_stock` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `cover_image` varchar(255) DEFAULT NULL,
  `shelf_location` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`id`, `category_id`, `publisher_id`, `isbn`, `title`, `description`, `publication_year`, `total_stock`, `available_stock`, `cover_image`, `shelf_location`, `status`, `created_at`, `updated_at`) VALUES
(1, 7, 1, '9786020658414', 'Atomic Habits', 'Koleksi buku LIBRARIA.', 2018, 5, 3, NULL, 'A-01', 'active', NULL, NULL),
(2, 6, 6, '9786022912820', 'Filosofi Teras', 'Koleksi buku LIBRARIA.', 2018, 4, 2, NULL, 'B-01', 'active', NULL, NULL),
(3, 1, 4, '9786022916620', 'Laskar Pelangi', 'Koleksi buku LIBRARIA.', 2005, 6, 6, NULL, 'C-01', 'active', NULL, NULL),
(4, 1, 1, '9786020650609', 'Harry Potter', 'Koleksi buku LIBRARIA.', 1997, 3, 3, NULL, 'C-02', 'active', NULL, NULL),
(5, 1, 1, '9786024246947', 'Bumi', 'Koleksi buku LIBRARIA.', 2014, 5, 5, NULL, 'C-03', 'active', NULL, NULL),
(6, 1, 4, '9789791227780', 'Supernova', 'Koleksi buku LIBRARIA.', 2001, 4, 4, NULL, 'C-04', 'active', NULL, NULL),
(9, 8, 2, '0923742394232', 'omkeh', 'adalah', 2029, 5, 5, NULL, 'A-01', 'active', '2026-12-06 21:04:39', '2026-12-06 22:30:33'),
(10, 2, 2, '9786231234567', 'Dasar Pemrograman Web', 'apaaja', 2010, 3, 3, NULL, 'A-03', 'inactive', '2026-12-06 22:00:18', '2026-12-06 22:30:29'),
(11, 6, 5, '0923742394221', 'gdqwd21', 'dgdgf', 2054, 2, 2, NULL, 'A-05', 'active', '2026-12-06 22:31:17', '2026-12-06 23:00:27'),
(12, 6, 5, '0923742394237', 'gufthg', 'dgdgf', 2054, 2, 1, NULL, 'A-04', 'active', '2026-12-06 22:31:55', '2026-12-06 22:59:51'),
(13, 7, 5, '0923742394235', 'Apa aja', 'dasda', 2029, 6, 6, NULL, 'A-06', 'active', '2026-12-07 14:28:27', '2026-12-07 14:29:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `book_authors`
--

CREATE TABLE `book_authors` (
  `book_id` int(11) UNSIGNED NOT NULL,
  `author_id` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `book_authors`
--

INSERT INTO `book_authors` (`book_id`, `author_id`) VALUES
(1, 3),
(2, 4),
(3, 2),
(4, 8),
(5, 1),
(6, 5),
(11, 2),
(12, 3),
(12, 4),
(12, 8),
(13, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Novel', 'Kumpulan karya fiksi dan sastra', NULL, NULL),
(2, 'Teknologi', 'Buku teknologi dan komputer', NULL, NULL),
(3, 'Pendidikan', 'Buku pembelajaran dan akademik', NULL, NULL),
(4, 'Sejarah', 'Buku sejarah dan kebudayaan', NULL, NULL),
(5, 'Bisnis', 'Buku bisnis dan manajemen', NULL, NULL),
(6, 'Filsafat', 'Buku pemikiran dan filsafat', NULL, NULL),
(7, 'Pengembangan Diri', 'Buku motivasi dan pengembangan diri', NULL, NULL),
(8, 'Psikologi', 'Buku ilmu psikologi', NULL, NULL),
(9, 'ALE', 'Seni Budaya', '2026-12-07 17:02:46', '2026-12-07 17:07:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `fines`
--

CREATE TABLE `fines` (
  `id` int(11) UNSIGNED NOT NULL,
  `loan_detail_id` int(11) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `days_late` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `payment_status` varchar(20) NOT NULL DEFAULT 'unpaid',
  `paid_at` datetime DEFAULT NULL,
  `recorded_by` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `loans`
--

CREATE TABLE `loans` (
  `id` int(11) UNSIGNED NOT NULL,
  `member_id` int(11) UNSIGNED NOT NULL,
  `processed_by` int(11) UNSIGNED NOT NULL,
  `loan_code` varchar(30) NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loans`
--

INSERT INTO `loans` (`id`, `member_id`, `processed_by`, `loan_code`, `loan_date`, `due_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 6, 2, 'LBR-20261207211815-BE0448', '2026-12-07', '2026-12-08', 'active', 'Balikin Kocak', '2026-12-07 21:18:15', '2026-12-07 21:18:15'),
(2, 1, 2, 'LBR-20261207212308-B6C07C', '2026-12-07', '2026-12-09', 'completed', 'balik', '2026-12-07 21:23:08', '2026-12-07 21:47:58'),
(3, 2, 2, 'LBR-20261207221203-063EBA', '2026-12-09', '2026-12-17', 'active', 'gda', '2026-12-07 22:12:03', '2026-12-07 22:12:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loan_details`
--

CREATE TABLE `loan_details` (
  `id` int(11) UNSIGNED NOT NULL,
  `loan_id` int(11) UNSIGNED NOT NULL,
  `book_id` int(11) UNSIGNED NOT NULL,
  `quantity` int(11) UNSIGNED NOT NULL,
  `returned_quantity` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'borrowed',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loan_details`
--

INSERT INTO `loan_details` (`id`, `loan_id`, `book_id`, `quantity`, `returned_quantity`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 12, 2, 1, 'borrowed', '2026-12-07 21:18:15', '2026-12-07 21:50:51'),
(2, 2, 13, 3, 3, 'returned', '2026-12-07 21:23:08', '2026-12-07 21:47:58'),
(3, 3, 6, 2, 2, 'returned', '2026-12-07 22:12:03', '2026-12-07 22:12:57'),
(4, 3, 1, 3, 1, 'borrowed', '2026-12-07 22:12:03', '2026-12-07 22:12:57'),
(5, 3, 2, 2, 0, 'borrowed', '2026-12-07 22:12:03', '2026-12-07 22:12:03');

--
-- Trigger `loan_details`
--
DELIMITER $$
CREATE TRIGGER `trg_validasi_pengembalian_buku` BEFORE UPDATE ON `loan_details` FOR EACH ROW BEGIN
    IF NEW.returned_quantity > NEW.quantity THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Jumlah buku dikembalikan tidak boleh melebihi jumlah buku yang dipinjam.';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `members`
--

CREATE TABLE `members` (
  `id` int(11) UNSIGNED NOT NULL,
  `registered_by` int(11) UNSIGNED DEFAULT NULL,
  `member_code` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `registered_at` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `members`
--

INSERT INTO `members` (`id`, `registered_by`, `member_code`, `name`, `gender`, `address`, `phone`, `email`, `registered_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'MBR-0001', 'Andi Pratama', 'male', 'Tangerang', '081234567801', 'andi@example.test', '2026-12-05', 'active', NULL, NULL),
(2, 2, 'MBR-0002', 'Siti Rahma', 'female', 'Serang', '081234567802', 'siti@example.test', '2026-12-05', 'active', NULL, NULL),
(3, 2, 'MBR-0003', 'Budi Santoso', 'male', 'Cikande', '081234567803', 'budi@example.test', '2026-12-05', 'active', NULL, NULL),
(4, 2, 'MBR-0004', 'Dewi Anggraini', 'female', 'Tangerang', '081234567804', 'dewi@example.test', '2026-12-05', 'active', NULL, NULL),
(5, 2, 'MBR-0005', 'Rizky Maulana', 'male', 'Serang', '081234567805', 'rizky@example.test', '2026-12-05', 'active', NULL, NULL),
(6, 1, 'MBR-0006', 'Fajar Rama', 'Male', 'app', '081234567806', 'ajar@example.test', '2026-12-07', 'active', '2026-12-07 15:31:20', '2026-12-07 16:47:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-12-05-153015', 'App\\Database\\Migrations\\CreateRolesTable', 'default', 'App', 1796484971, 1),
(2, '2026-12-05-153124', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1796484971, 1),
(3, '2026-12-05-153919', 'App\\Database\\Migrations\\CreateMembersTable', 'default', 'App', 1796485303, 2),
(4, '2026-12-05-154011', 'App\\Database\\Migrations\\CreateCategoriesTable', 'default', 'App', 1796485303, 2),
(5, '2026-12-05-154038', 'App\\Database\\Migrations\\CreatePublishersTable', 'default', 'App', 1796485303, 2),
(6, '2026-12-05-154104', 'App\\Database\\Migrations\\CreateAuthorsTable', 'default', 'App', 1796485304, 2),
(7, '2026-12-05-154315', 'App\\Database\\Migrations\\CreateBooksTable', 'default', 'App', 1796485476, 3),
(8, '2026-12-05-154402', 'App\\Database\\Migrations\\CreateBookAuthorsTable', 'default', 'App', 1796485476, 3),
(9, '2026-12-05-154625', 'App\\Database\\Migrations\\CreateLoansTable', 'default', 'App', 1796485685, 4),
(10, '2026-12-05-154647', 'App\\Database\\Migrations\\CreateLoanDetailsTable', 'default', 'App', 1796485686, 4),
(11, '2026-12-05-154712', 'App\\Database\\Migrations\\CreateReturnsTable', 'default', 'App', 1796485686, 4),
(12, '2026-12-05-154735', 'App\\Database\\Migrations\\CreateReturnDetailsTable', 'default', 'App', 1796485686, 4),
(13, '2026-12-05-154932', 'App\\Database\\Migrations\\CreateFinesTable', 'default', 'App', 1796485833, 5),
(14, '2026-12-05-154955', 'App\\Database\\Migrations\\CreateReservationsTable', 'default', 'App', 1796485834, 5),
(15, '2026-12-05-155051', 'App\\Database\\Migrations\\CreateActivityLogsTable', 'default', 'App', 1796485874, 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `publishers`
--

CREATE TABLE `publishers` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `publishers`
--

INSERT INTO `publishers` (`id`, `name`, `address`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'Gramedia Pustaka Utama', 'Jakarta, Indonesia', NULL, NULL, NULL),
(2, 'Erlangga', 'Jakarta, Indonesia', NULL, NULL, NULL),
(3, 'Mizan Publishing', 'Bandung, Indonesia', NULL, NULL, NULL),
(4, 'Bentang Pustaka', 'Yogyakarta, Indonesia', NULL, NULL, NULL),
(5, 'Elex Media Komputindo', 'Jakarta, Indonesia', NULL, NULL, NULL),
(6, 'Penerbit Buku Kompas', 'Jakarta', NULL, NULL, NULL),
(7, 'Fithyaa', 'Omkeh', '081234567806', '2026-12-07 17:43:30', '2026-12-07 17:53:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) UNSIGNED NOT NULL,
  `member_id` int(11) UNSIGNED NOT NULL,
  `book_id` int(11) UNSIGNED NOT NULL,
  `handled_by` int(11) UNSIGNED DEFAULT NULL,
  `reservation_code` varchar(30) NOT NULL,
  `reservation_date` datetime NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `returns`
--

CREATE TABLE `returns` (
  `id` int(11) UNSIGNED NOT NULL,
  `processed_by` int(11) UNSIGNED NOT NULL,
  `return_code` varchar(30) NOT NULL,
  `return_date` datetime NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `returns`
--

INSERT INTO `returns` (`id`, `processed_by`, `return_code`, `return_date`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 'RET-20261207214715-FC5F80', '2026-12-07 21:47:15', 'gda', '2026-12-07 21:47:15', '2026-12-07 21:47:15'),
(3, 2, 'RET-20261207214758-1DD8F3', '2026-12-07 21:47:58', '', '2026-12-07 21:47:58', '2026-12-07 21:47:58'),
(4, 2, 'RET-20261207215051-B1A86F', '2026-12-07 21:50:51', '', '2026-12-07 21:50:51', '2026-12-07 21:50:51'),
(5, 2, 'RET-20261207221257-DBF322', '2026-12-07 22:12:57', '', '2026-12-07 22:12:57', '2026-12-07 22:12:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `return_details`
--

CREATE TABLE `return_details` (
  `id` int(11) UNSIGNED NOT NULL,
  `return_id` int(11) UNSIGNED NOT NULL,
  `loan_detail_id` int(11) UNSIGNED NOT NULL,
  `quantity` int(11) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `return_details`
--

INSERT INTO `return_details` (`id`, `return_id`, `loan_detail_id`, `quantity`, `created_at`) VALUES
(1, 1, 2, 2, '2026-12-07 21:47:15'),
(2, 3, 2, 1, '2026-12-07 21:47:58'),
(3, 4, 1, 1, '2026-12-07 21:50:51'),
(4, 5, 3, 2, '2026-12-07 22:12:57'),
(5, 5, 4, 1, '2026-12-07 22:12:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` int(11) UNSIGNED NOT NULL,
  `role_name` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Pengelola utama seluruh sistem LIBRARIA', NULL, NULL),
(2, 'Petugas', 'Pengelola operasional perpustakaan', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `role_id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `username`, `email`, `password`, `phone`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrator', 'admin', 'admin@libraria.local', '$2y$10$ubdZien36v4Ww.Ykhgs1PecEVu9mgZN4l6mcxnTnPwop8D4X7lTmm', '080000000001', 'active', NULL, NULL),
(2, 2, 'Petugas LIBRARIA', 'petugas01', 'petugas@libraria.local', '$2y$10$3xS8RkHj2K9eSijUR36hZu5mas8tgqWUrLJAKdaelIItvQt6je8g2', '080000000002', 'active', NULL, '2026-12-07 22:55:03'),
(3, 2, 'Petugas Percobaan', 'petugas02', 'petugas01@example.com', '$2y$10$1BfMQGeGLD9SWyFZloj2se6V36kfTGEUfR.fY1l4VPooHZElD40oy', '081234567890', 'active', '2026-12-07 22:52:44', '2026-12-08 02:50:45');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_data_anggota`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `view_data_anggota` (
`id` int(11) unsigned
,`member_code` varchar(30)
,`name` varchar(100)
,`gender` varchar(10)
,`address` text
,`phone` varchar(20)
,`email` varchar(100)
,`registered_at` date
,`status` varchar(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_data_buku`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `view_data_buku` (
`id` int(11) unsigned
,`title` varchar(200)
,`nama_kategori` varchar(100)
,`available_stock` int(11) unsigned
,`total_stock` int(11) unsigned
,`status` varchar(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_data_peminjaman`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `view_data_peminjaman` (
`loan_code` varchar(30)
,`member_code` varchar(30)
,`nama_anggota` varchar(100)
,`judul_buku` varchar(200)
,`jumlah_dipinjam` int(11) unsigned
,`jumlah_dikembalikan` int(11) unsigned
,`loan_date` date
,`due_date` date
,`status_peminjaman` varchar(30)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `view_data_anggota`
--
DROP TABLE IF EXISTS `view_data_anggota`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_data_anggota`  AS SELECT `members`.`id` AS `id`, `members`.`member_code` AS `member_code`, `members`.`name` AS `name`, `members`.`gender` AS `gender`, `members`.`address` AS `address`, `members`.`phone` AS `phone`, `members`.`email` AS `email`, `members`.`registered_at` AS `registered_at`, `members`.`status` AS `status` FROM `members` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_data_buku`
--
DROP TABLE IF EXISTS `view_data_buku`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_data_buku`  AS SELECT `books`.`id` AS `id`, `books`.`title` AS `title`, `categories`.`name` AS `nama_kategori`, `books`.`available_stock` AS `available_stock`, `books`.`total_stock` AS `total_stock`, `books`.`status` AS `status` FROM (`books` join `categories` on(`books`.`category_id` = `categories`.`id`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_data_peminjaman`
--
DROP TABLE IF EXISTS `view_data_peminjaman`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_data_peminjaman`  AS SELECT `l`.`loan_code` AS `loan_code`, `m`.`member_code` AS `member_code`, `m`.`name` AS `nama_anggota`, `b`.`title` AS `judul_buku`, `ld`.`quantity` AS `jumlah_dipinjam`, `ld`.`returned_quantity` AS `jumlah_dikembalikan`, `l`.`loan_date` AS `loan_date`, `l`.`due_date` AS `due_date`, `l`.`status` AS `status_peminjaman` FROM (((`loans` `l` join `members` `m` on(`l`.`member_id` = `m`.`id`)) join `loan_details` `ld` on(`l`.`id` = `ld`.`loan_id`)) join `books` `b` on(`ld`.`book_id` = `b`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `action` (`action`),
  ADD KEY `created_at` (`created_at`);

--
-- Indeks untuk tabel `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `name` (`name`);

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `title` (`title`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `publisher_id` (`publisher_id`),
  ADD KEY `idx_books_status_stock` (`status`,`available_stock`);

--
-- Indeks untuk tabel `book_authors`
--
ALTER TABLE `book_authors`
  ADD PRIMARY KEY (`book_id`,`author_id`),
  ADD KEY `book_authors_author_id_foreign` (`author_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indeks untuk tabel `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_detail_id` (`loan_detail_id`),
  ADD KEY `recorded_by` (`recorded_by`),
  ADD KEY `payment_status` (`payment_status`);

--
-- Indeks untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_code` (`loan_code`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `loan_date` (`loan_date`),
  ADD KEY `status` (`status`);

--
-- Indeks untuk tabel `loan_details`
--
ALTER TABLE `loan_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_id` (`loan_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indeks untuk tabel `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_code` (`member_code`),
  ADD KEY `registered_by` (`registered_by`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `publishers`
--
ALTER TABLE `publishers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `name` (`name`);

--
-- Indeks untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reservation_code` (`reservation_code`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `handled_by` (`handled_by`),
  ADD KEY `status` (`status`);

--
-- Indeks untuk tabel `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `return_code` (`return_code`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `return_date` (`return_date`);

--
-- Indeks untuk tabel `return_details`
--
ALTER TABLE `return_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `return_id` (`return_id`),
  ADD KEY `loan_detail_id` (`loan_detail_id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `fines`
--
ALTER TABLE `fines`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `loan_details`
--
ALTER TABLE `loan_details`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `publishers`
--
ALTER TABLE `publishers`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `return_details`
--
ALTER TABLE `return_details`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Ketidakleluasaan untuk tabel `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_publisher_id_foreign` FOREIGN KEY (`publisher_id`) REFERENCES `publishers` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `book_authors`
--
ALTER TABLE `book_authors`
  ADD CONSTRAINT `book_authors_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_authors_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `fines`
--
ALTER TABLE `fines`
  ADD CONSTRAINT `fines_loan_detail_id_foreign` FOREIGN KEY (`loan_detail_id`) REFERENCES `loan_details` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fines_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Ketidakleluasaan untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `loan_details`
--
ALTER TABLE `loan_details`
  ADD CONSTRAINT `loan_details_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loan_details_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_registered_by_foreign` FOREIGN KEY (`registered_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `reservations_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `return_details`
--
ALTER TABLE `return_details`
  ADD CONSTRAINT `return_details_loan_detail_id_foreign` FOREIGN KEY (`loan_detail_id`) REFERENCES `loan_details` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_details_return_id_foreign` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
