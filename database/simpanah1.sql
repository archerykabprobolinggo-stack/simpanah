-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 01 Okt 2026 pada 01.49
-- Versi server: 8.0.30
-- Versi PHP: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `simpanah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `athlete_program`
--

CREATE TABLE `athlete_program` (
  `id` bigint UNSIGNED NOT NULL,
  `program_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assigned',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `athlete_program`
--

INSERT INTO `athlete_program` (`id`, `program_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'completed', '2026-09-30 00:51:18', '2026-09-30 01:18:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `atlas_recommendations`
--

CREATE TABLE `atlas_recommendations` (
  `id` bigint UNSIGNED NOT NULL,
  `athlete_id` bigint UNSIGNED NOT NULL,
  `scoring_session_id` bigint UNSIGNED DEFAULT NULL,
  `recommended_program` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status_approval` enum('pending','approved','modified','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `coach_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `division_id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age_group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_distance` int NOT NULL,
  `target_face_size` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('L','P','Semua') COLLATE utf8mb4_unicode_ci DEFAULT 'Semua',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `division_id`, `name`, `age_group`, `target_distance`, `target_face_size`, `gender`, `created_at`, `updated_at`) VALUES
(2, 1, 'Standar Nasional U-15', 'U-15', 30, '80 cm', 'Semua', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(3, 1, 'Standar Nasional U-21', 'U-21', 40, '80 cm', 'Semua', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(4, 2, 'Recurve Umum / Senior', 'Senior', 70, '122 cm', 'Semua', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(5, 3, 'Compound Umum / Senior', 'Senior', 50, '80 cm 6-ring', 'Semua', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(6, 4, 'Barebow Umum / Senior', 'Senior', 50, '122 cm', 'Semua', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(7, 1, 'Standar Nasional (SN)', 'U10', 10, '80 cm', 'Semua', '2026-09-22 21:11:53', '2026-09-22 21:11:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `divisions`
--

INSERT INTO `divisions` (`id`, `name`, `code`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Standar Nasional', 'SN', 'Divisi busur standar nasional / fita standar', 'aktif', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(2, 'Recurve', 'RC', 'Divisi busur recurve olimpiade', 'aktif', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(3, 'Compound', 'CP', 'Divisi busur compound', 'aktif', '2026-09-23 04:06:55', '2026-09-23 04:06:55'),
(4, 'Barebow', 'BB', 'Divisi busur tanpa visir/alat bidik', 'aktif', '2026-09-23 04:06:55', '2026-09-23 04:06:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organizer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date` date NOT NULL,
  `event_end_date` date DEFAULT NULL,
  `registration_deadline` date NOT NULL,
  `thb_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `events`
--

INSERT INTO `events` (`id`, `title`, `organizer`, `description`, `location`, `event_date`, `event_end_date`, `registration_deadline`, `thb_file`, `poster`, `status`, `created_at`, `updated_at`) VALUES
(1, 'SAC', 'PERPANI Situbondo', NULL, 'Lapangan Situbondo', '2026-10-12', NULL, '2026-10-08', 'events/thb/G4dC5qP39wrZF1Jb7En6FKIAFl18pbeiZ01bPX03.docx', 'events/posters/2Jfvtiyo61ggO47iC0b8G4JT9hy70BvF7SjonxO5.jpg', 'draft', '2026-09-29 00:05:35', '2026-09-29 00:08:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` bigint UNSIGNED NOT NULL,
  `event_id` bigint UNSIGNED NOT NULL,
  `athlete_id` bigint UNSIGNED NOT NULL,
  `coach_id` bigint UNSIGNED NOT NULL,
  `division` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_status` enum('pending','diproses','terdaftar','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `groups`
--

CREATE TABLE `groups` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('reguler','tc_event') COLLATE utf8mb4_unicode_ci DEFAULT 'reguler',
  `division` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_distance` int NOT NULL,
  `age_category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `head_coach_id` bigint UNSIGNED DEFAULT NULL,
  `target_score` int DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `groups`
--

INSERT INTO `groups` (`id`, `name`, `type`, `division`, `target_distance`, `age_category`, `head_coach_id`, `target_score`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Nasional 40 M to SAC', 'tc_event', 'Standard Bow', 40, 'Senior', 3, 660, 'aktif', 'target emas 1', '2026-09-21 01:10:03', '2026-09-21 01:10:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `group_users`
--

CREATE TABLE `group_users` (
  `id` bigint UNSIGNED NOT NULL,
  `group_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `role_in_group` enum('atlet','assistant_coach') COLLATE utf8mb4_unicode_ci DEFAULT 'atlet',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `group_users`
--

INSERT INTO `group_users` (`id`, `group_id`, `user_id`, `role_in_group`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'atlet', '2026-09-21 01:11:42', '2026-09-21 01:11:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `items`
--

CREATE TABLE `items` (
  `id` bigint UNSIGNED NOT NULL,
  `group_type` enum('AG','GEN') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AG',
  `category_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('busur','anak_panah','target_face','bantalan','aksesoris','lainnya') COLLATE utf8mb4_unicode_ci DEFAULT 'busur',
  `brand` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specification` text COLLATE utf8mb4_unicode_ci,
  `quantity` int UNSIGNED DEFAULT '1',
  `condition` enum('baik','perlu_perbaikan','rusak') COLLATE utf8mb4_unicode_ci DEFAULT 'baik',
  `status` enum('tersedia','dipinjam','maintenance') COLLATE utf8mb4_unicode_ci DEFAULT 'tersedia',
  `borrower_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `items`
--

INSERT INTO `items` (`id`, `group_type`, `category_code`, `sub_category`, `code`, `name`, `category`, `brand`, `specification`, `quantity`, `condition`, `status`, `borrower_id`, `created_at`, `updated_at`) VALUES
(1, 'AG', '', NULL, 'INV-BSR-001', 'Busur Cartel Sirius Plus', 'busur', 'Cartel', 'Handle 24 inch, Limbs 28 lbs', 1, 'baik', 'tersedia', NULL, '2026-09-23 04:13:10', '2026-09-23 04:13:10'),
(2, 'AG', '', NULL, 'INV-BSR-002', 'Busur SF Optimo', 'busur', 'SF Archery', 'Handle 20 inch, Limbs 18 lbs', 1, 'baik', 'tersedia', NULL, '2026-09-23 04:13:10', '2026-09-23 04:13:10'),
(3, 'AG', '', NULL, 'INV-TGT-001', 'Bantalan Target Spon 10cm', 'bantalan', 'Local', '100cm x 100cm', 5, 'baik', 'tersedia', NULL, '2026-09-23 04:13:10', '2026-09-23 04:13:10'),
(5, 'GEN', 'LOG', 'Kotak P3K', 'GEN-LOG-001', 'Tepak Obat', 'busur', 'naya', 'warna biru', 1, 'baik', 'tersedia', NULL, '2026-09-28 23:28:22', '2026-09-28 23:28:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_29_063727_create_events_table', 2),
(5, '2026_09_29_063728_create_event_registrations_table', 3),
(6, '2026_08_28_063716_add_role_to_users_table', 4),
(7, '2026_09_03_012620_create_items_table', 5),
(8, '2026_09_03_082203_update_users_table_for_equipment', 6),
(9, '2026_09_21_053345_modify_role_column_in_users_table', 6),
(10, '2026_09_21_071643_create_groups_table', 6),
(11, '2026_09_21_071644_create_group_users_table', 6),
(12, '2026_09_21_080012_create_atlas_recommendations_table', 6),
(13, '2026_09_30_064852_create_program_user_table', 6),
(14, '2026_09_30_071008_update_programs_table_for_archery_structure', 7),
(15, '2026_09_30_071730_create_training_programs_table', 7),
(16, '2026_10_01_005951_create_scorings_table', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `program_user`
--

CREATE TABLE `program_user` (
  `id` bigint UNSIGNED NOT NULL,
  `program_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `scorings`
--

CREATE TABLE `scorings` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `session_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Latihan',
  `distance` int NOT NULL DEFAULT '30',
  `target_face` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Full Ring',
  `arrow_scores` json NOT NULL,
  `total_score` int NOT NULL DEFAULT '0',
  `total_x` int NOT NULL DEFAULT '0',
  `total_ten` int NOT NULL DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scorings`
--

INSERT INTO `scorings` (`id`, `user_id`, `session_type`, `distance`, `target_face`, `arrow_scores`, `total_score`, `total_x`, `total_ten`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 'Latihan Rutin', 30, 'Full Ring (1-10)', '[[\"9\", \"8\", \"8\", \"8\", \"8\", \"8\"], [\"10\", \"9\", \"9\", \"9\", \"9\", \"9\"], [\"10\", \"10\", \"9\", \"9\", \"9\", \"7\"], [\"9\", \"9\", \"9\", \"9\", \"9\", \"8\"], [\"10\", \"10\", \"10\", \"9\", \"9\", \"9\"], [\"x\", \"x\", \"x\", \"10\", \"10\", \"9\"]]', 327, 3, 11, 'hari ini angin dikit', '2026-09-30 18:37:16', '2026-09-30 18:37:16'),
(2, 2, 'Latihan Rutin', 30, 'Full Ring (1-10)', '[[\"10\", \"10\", \"8\", \"8\", \"8\", \"8\"], [\"10\", \"9\", \"9\", \"9\", \"9\", \"9\"], [\"10\", \"10\", \"9\", \"9\", \"9\", \"7\"], [\"9\", \"9\", \"9\", \"9\", \"9\", \"8\"], [\"10\", \"10\", \"10\", \"9\", \"9\", \"8\"], [\"x\", \"x\", \"x\", \"10\", \"10\", \"8\"]]', 328, 3, 13, NULL, '2026-09-30 18:38:13', '2026-09-30 18:38:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('pkqoDAJCSRgwH4IGn8j1eB1OQtN15ANh8xxQNYxc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', 'eyJfdG9rZW4iOiJ1a1NNc0FNWmZiZ3RFcWNsams0R1pjYTYxd2lTdG4zREtWanlwTjVSIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9ncm91cFwvY3JlYXRlIiwicm91dGUiOiJhZG1pbi5ncm91cC5jcmVhdGUifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1790819104);

-- --------------------------------------------------------

--
-- Struktur dari tabel `training_programs`
--

CREATE TABLE `training_programs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phase` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exercise_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_arrow` int DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `coach_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `training_programs`
--

INSERT INTO `training_programs` (`id`, `title`, `phase`, `category`, `exercise_type`, `target_arrow`, `start_date`, `end_date`, `description`, `coach_id`, `created_at`, `updated_at`) VALUES
(1, 'latihaan kekuatan fisik atas', 'Foundation', 'Gym Strength', '[\"Lat Pulldown (Draw Strength)\",\"Shoulder Press (Holding)\"]', NULL, '2026-09-30', '2026-10-02', 'oke', NULL, '2026-09-30 00:33:36', '2026-09-30 00:33:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'atlet',
  `gender` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pob` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `doc_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doc_ktp_kia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doc_akte` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_year` year DEFAULT NULL,
  `division` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `distance` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `age` int UNSIGNED DEFAULT NULL,
  `category_age` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `riser_handle` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `limbs` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sight` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stabilizer` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arrow_spine` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arrow_count` int UNSIGNED DEFAULT '0',
  `gear_readiness` enum('Siap','Perlu Perbaikan','Belum Lengkap') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_athlete` tinyint(1) DEFAULT '0',
  `license_level` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coaching_specialization` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doc_certificate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `arrow` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `nik`, `email`, `email_verified_at`, `password`, `role`, `gender`, `pob`, `birth_date`, `phone`, `photo`, `address`, `doc_kk`, `doc_ktp_kia`, `doc_akte`, `join_year`, `division`, `category`, `distance`, `age`, `category_age`, `riser_handle`, `limbs`, `sight`, `stabilizer`, `arrow_spine`, `arrow_count`, `gear_readiness`, `is_athlete`, `license_level`, `license_number`, `coaching_specialization`, `doc_certificate`, `status`, `remember_token`, `created_at`, `updated_at`, `arrow`) VALUES
(1, 'Administrator', 'admin', NULL, NULL, NULL, '$2y$12$B9/.ZxG5nATsSM1STcXg6OdnaaquNrSLLgzcvN9E1MLQSs.H8ZbWa', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'aktif', NULL, '2026-09-21 00:47:44', '2026-09-21 00:47:44', NULL),
(2, 'ferdi candra aditiya', 'ferdi', '3513205107740091', 'ferdicandra195@gmail.com', NULL, '$2y$12$x1vfJyq5uUfSylNveA8q.ev86Rcz1i0O963pQU4tQDMCDfNtm9DES', 'atlet', 'L', 'Probolinggo', '2005-01-08', '081334758276', 'atlet/photos/qL0LJoWju8wTJB4m0LSogNUt6IH8esmYTW01KCzg.png', 'bantaran', 'atlet/docs/FbqfHRyrL3HBJUmT4QLtbLwcavZKxu6Bj04eovJk.png', 'atlet/docs/aOzxNDX9DxPzlRl0xtvhiNF6wz7eQjPAi8AxVlUc.png', 'atlet/docs/cWiCKfdZPVuT8WvsE7vScXsErHwMPZzHTH9orcnA.png', '2026', 'Standar Nasional', 'U-21 Standar Nasional', '40 Meter', 21, 'U-21', 'Cartel', 'Cartel Sirius 24 Lbs', 'focus', 'cartel', 'easton platinum 1415', 5, 'Siap', 0, NULL, NULL, NULL, NULL, 'aktif', NULL, '2026-09-21 00:56:20', '2026-09-21 00:56:54', NULL),
(3, 'ferdi candra aditiya', 'candra', NULL, 'ferdicandra1945@gmail.com', NULL, '$2y$12$6f7RsQYiRUf0bnT2LP8mVeiVGUZ6yftg7thGEBVlXc5kcCNobZSwq', 'coach', NULL, NULL, NULL, '081334758278', 'pelatih/photos/g8dqzub7C2kMxNoK1OxfzZJevfMdM8Sg4lzCnxMT.png', 'Jl. Raya Leces No. A3, Kolla', NULL, NULL, NULL, NULL, 'recuve', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 1, 'Tanpa Lisensi', '1244567778', 'recuve, standard nasional', 'pelatih/certificates/ZcpKqCyec7YRPm3v0cXUWRIADEi5Fi1B7b7DT0VW.png', 'aktif', NULL, '2026-09-21 00:57:39', '2026-09-21 00:58:02', NULL),
(4, 'FAEYZA AL-FATTAH HERMAWAN', 'eyza', NULL, 'eyza@gmail.com', NULL, '$2y$12$.yZE5vr.KpymMA7hno7G5.IZzGzlhP7ewOoz/78BXPqtaphS6ysWe', 'atlet', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'aktif', NULL, '2026-09-29 00:34:25', '2026-09-29 00:34:25', NULL);

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `athlete_program`
--
ALTER TABLE `athlete_program`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `atlas_recommendations`
--
ALTER TABLE `atlas_recommendations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_atlas_athlete` (`athlete_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_categories_division` (`division_id`);

--
-- Indeks untuk tabel `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indeks untuk tabel `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_registrations_event_id_foreign` (`event_id`),
  ADD KEY `event_registrations_athlete_id_foreign` (`athlete_id`),
  ADD KEY `event_registrations_coach_id_foreign` (`coach_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_groups_head_coach` (`head_coach_id`);

--
-- Indeks untuk tabel `group_users`
--
ALTER TABLE `group_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_gu_group` (`group_id`),
  ADD KEY `fk_gu_user` (`user_id`);

--
-- Indeks untuk tabel `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `fk_items_borrower` (`borrower_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `program_user`
--
ALTER TABLE `program_user`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `scorings`
--
ALTER TABLE `scorings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scorings_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `training_programs`
--
ALTER TABLE `training_programs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `athlete_program`
--
ALTER TABLE `athlete_program`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `atlas_recommendations`
--
ALTER TABLE `atlas_recommendations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `groups`
--
ALTER TABLE `groups`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `group_users`
--
ALTER TABLE `group_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `program_user`
--
ALTER TABLE `program_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `scorings`
--
ALTER TABLE `scorings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `training_programs`
--
ALTER TABLE `training_programs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `atlas_recommendations`
--
ALTER TABLE `atlas_recommendations`
  ADD CONSTRAINT `fk_atlas_athlete` FOREIGN KEY (`athlete_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_division` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD CONSTRAINT `event_registrations_athlete_id_foreign` FOREIGN KEY (`athlete_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_registrations_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_registrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `fk_groups_head_coach` FOREIGN KEY (`head_coach_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `group_users`
--
ALTER TABLE `group_users`
  ADD CONSTRAINT `fk_gu_group` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_gu_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `fk_items_borrower` FOREIGN KEY (`borrower_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `scorings`
--
ALTER TABLE `scorings`
  ADD CONSTRAINT `scorings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
