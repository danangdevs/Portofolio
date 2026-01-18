-- =====================================================
-- Database: uas_portfolio
-- Personal Portfolio Website - UAS Pemrograman Web 3
-- =====================================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS `uas_portfolio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `uas_portfolio`;

-- =====================================================
-- Tabel: profiles
-- Menyimpan data profil pemilik website
-- =====================================================
CREATE TABLE IF NOT EXISTS `profiles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `title` VARCHAR(255) NULL,
    `bio` TEXT NULL,
    `email` VARCHAR(255) NULL,
    `phone` VARCHAR(50) NULL,
    `address` VARCHAR(255) NULL,
    `photo` VARCHAR(255) NULL,
    `github` VARCHAR(255) NULL,
    `linkedin` VARCHAR(255) NULL,
    `instagram` VARCHAR(255) NULL,
    `twitter` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel: skills
-- Menyimpan keahlian dengan level persentase
-- =====================================================
CREATE TABLE IF NOT EXISTS `skills` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `percentage` INT NOT NULL DEFAULT 0,
    `icon` VARCHAR(255) NULL,
    `category` VARCHAR(255) NOT NULL DEFAULT 'Technical',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel: projects
-- Menyimpan portfolio proyek
-- =====================================================
CREATE TABLE IF NOT EXISTS `projects` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `image` VARCHAR(255) NULL,
    `demo_url` VARCHAR(255) NULL,
    `github_url` VARCHAR(255) NULL,
    `technologies` VARCHAR(500) NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel: contacts
-- Menyimpan pesan dari pengunjung
-- =====================================================
CREATE TABLE IF NOT EXISTS `contacts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `subject` VARCHAR(255) NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel Laravel: users (default)
-- =====================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel Laravel: sessions
-- =====================================================
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel Laravel: cache
-- =====================================================
CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel Laravel: jobs
-- =====================================================
CREATE TABLE IF NOT EXISTS `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabel Laravel: migrations
-- =====================================================
CREATE TABLE IF NOT EXISTS `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- DATA SAMPLE
-- =====================================================

-- Insert Profile
INSERT INTO `profiles` (`name`, `title`, `bio`, `email`, `phone`, `address`, `photo`, `github`, `linkedin`, `instagram`, `twitter`, `created_at`, `updated_at`) VALUES
('John Doe', 'Full Stack Web Developer', 'Saya adalah seorang web developer yang passionate dalam membangun aplikasi web modern dan responsif. Dengan pengalaman lebih dari 3 tahun di bidang pengembangan web, saya menguasai berbagai teknologi frontend dan backend. Saya selalu bersemangat untuk belajar teknologi baru dan menerapkannya dalam proyek-proyek yang saya kerjakan.', 'johndoe@example.com', '+62 812 3456 7890', 'Jakarta, Indonesia', NULL, 'https://github.com/johndoe', 'https://linkedin.com/in/johndoe', 'https://instagram.com/johndoe', 'https://twitter.com/johndoe', NOW(), NOW());

-- Insert Skills
INSERT INTO `skills` (`name`, `percentage`, `icon`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES
('HTML & CSS', 95, 'fab fa-html5', 'Frontend', 1, NOW(), NOW()),
('JavaScript', 90, 'fab fa-js', 'Frontend', 2, NOW(), NOW()),
('PHP', 88, 'fab fa-php', 'Backend', 3, NOW(), NOW()),
('Laravel', 85, 'fab fa-laravel', 'Backend', 4, NOW(), NOW()),
('MySQL', 82, 'fas fa-database', 'Database', 5, NOW(), NOW()),
('TailwindCSS', 90, 'fab fa-css3', 'Frontend', 6, NOW(), NOW()),
('Git & GitHub', 85, 'fab fa-git-alt', 'Tools', 7, NOW(), NOW()),
('React.js', 75, 'fab fa-react', 'Frontend', 8, NOW(), NOW());

-- Insert Projects
INSERT INTO `projects` (`title`, `description`, `image`, `demo_url`, `github_url`, `technologies`, `is_featured`, `sort_order`, `created_at`, `updated_at`) VALUES
('E-Commerce Platform', 'Sebuah platform e-commerce lengkap dengan fitur keranjang belanja, pembayaran, dan manajemen produk. Dibangun dengan Laravel dan TailwindCSS.', NULL, 'https://demo.example.com/ecommerce', 'https://github.com/johndoe/ecommerce', 'Laravel,MySQL,TailwindCSS,Alpine.js', 1, 1, NOW(), NOW()),
('Task Management App', 'Aplikasi manajemen tugas dengan fitur drag-and-drop, reminder, dan kolaborasi tim. Menggunakan React untuk frontend yang interaktif.', NULL, 'https://demo.example.com/taskapp', 'https://github.com/johndoe/taskapp', 'React,Node.js,MongoDB,TailwindCSS', 1, 2, NOW(), NOW()),
('Blog CMS', 'Content Management System untuk blog dengan editor WYSIWYG, kategori, tag, dan optimasi SEO.', NULL, 'https://demo.example.com/blog', 'https://github.com/johndoe/blog-cms', 'Laravel,Vue.js,MySQL,TailwindCSS', 1, 3, NOW(), NOW()),
('Weather Dashboard', 'Dashboard cuaca real-time dengan visualisasi data dan prediksi 7 hari ke depan menggunakan API OpenWeatherMap.', NULL, 'https://demo.example.com/weather', 'https://github.com/johndoe/weather', 'JavaScript,Chart.js,API,CSS3', 0, 4, NOW(), NOW());

-- Insert Sample Contacts
INSERT INTO `contacts` (`name`, `email`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
('Budi Santoso', 'budi@example.com', 'Pertanyaan tentang Project', 'Halo, saya tertarik dengan project e-commerce yang Anda buat. Apakah bisa dimodifikasi untuk toko online fashion?', 0, NOW(), NOW()),
('Siti Rahayu', 'siti@example.com', 'Kerja Sama', 'Saya ingin mengajak kerja sama untuk mengembangkan aplikasi mobile. Mohon hubungi saya untuk diskusi lebih lanjut.', 1, NOW(), NOW());

-- Insert Migration Records
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_01_12_000001_create_profiles_table', 1),
('2026_01_12_000002_create_skills_table', 1),
('2026_01_12_000003_create_projects_table', 1),
('2026_01_12_000004_create_contacts_table', 1);

-- =====================================================
-- SELESAI!
-- Import file ini melalui phpMyAdmin atau HeidiSQL
-- =====================================================
