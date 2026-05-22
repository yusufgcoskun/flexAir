-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 22 May 2026, 13:04:38
-- Sunucu sürümü: 9.5.0
-- PHP Sürümü: 8.4.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `flexair`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('flexair-technology-cache-94d92f976fd06fd3e8cf53ec4e03d646', 'i:2;', 1779427762),
('flexair-technology-cache-94d92f976fd06fd3e8cf53ec4e03d646:timer', 'i:1779427762;', 1779427762),
('laravel-cache-94d92f976fd06fd3e8cf53ec4e03d646', 'i:1;', 1778138076),
('laravel-cache-94d92f976fd06fd3e8cf53ec4e03d646:timer', 'i:1778138076;', 1778138076);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `files`
--

CREATE TABLE `files` (
  `id` bigint UNSIGNED NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `files`
--

INSERT INTO `files` (`id`, `file_name`, `original_name`, `path`, `url`, `mime_type`, `size`, `created_at`, `updated_at`) VALUES
(1, 'carehouse.webp', 'carehouse.png', 'uploads/05.2026/carehouse.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/carehouse.webp', 'image/png', 2593559, '2026-05-04 02:54:50', '2026-05-04 02:54:50'),
(2, 'gym.webp', 'gym.png', 'uploads/05.2026/gym.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/gym.webp', 'image/png', 2929499, '2026-05-04 02:54:51', '2026-05-04 02:54:51'),
(3, 'havalandirma-ic.webp', 'havalandirma-ic.jpg', 'uploads/05.2026/havalandirma-ic.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-ic.webp', 'image/jpeg', 165665, '2026-05-04 02:54:52', '2026-05-04 02:54:52'),
(4, 'havalandirma-ic-2.webp', 'havalandirma-ic-2.jpg', 'uploads/05.2026/havalandirma-ic-2.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-ic-2.webp', 'image/jpeg', 126335, '2026-05-04 02:54:53', '2026-05-04 02:54:53'),
(5, 'havalandirma-kapagi.webp', 'havalandirma-kapagi.jpg', 'uploads/05.2026/havalandirma-kapagi.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-kapagi.webp', 'image/jpeg', 81917, '2026-05-04 02:54:53', '2026-05-04 02:54:53'),
(6, 'havalandirma-kapagi-2.webp', 'havalandirma-kapagi-2.jpg', 'uploads/05.2026/havalandirma-kapagi-2.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-kapagi-2.webp', 'image/jpeg', 156082, '2026-05-04 02:54:54', '2026-05-04 02:54:54'),
(7, 'havalandirma-kapagi-3.webp', 'havalandirma-kapagi-3.jpg', 'uploads/05.2026/havalandirma-kapagi-3.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-kapagi-3.webp', 'image/jpeg', 160753, '2026-05-04 02:54:55', '2026-05-04 02:54:55'),
(8, 'home.webp', 'home.jpg', 'uploads/05.2026/home.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/home.webp', 'image/jpeg', 577712, '2026-05-04 02:54:56', '2026-05-04 02:54:56'),
(9, 'hospital.webp', 'hospital.png', 'uploads/05.2026/hospital.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/hospital.webp', 'image/png', 2440268, '2026-05-04 02:54:57', '2026-05-04 02:54:57'),
(10, 'office.webp', 'office.png', 'uploads/05.2026/office.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/office.webp', 'image/png', 2527727, '2026-05-04 02:55:05', '2026-05-04 02:55:05'),
(11, 'school.webp', 'school.jpg', 'uploads/05.2026/school.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/school.webp', 'image/jpeg', 91691, '2026-05-04 02:55:05', '2026-05-04 02:55:05'),
(12, 'supermarket.webp', 'supermarket.png', 'uploads/05.2026/supermarket.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/supermarket.webp', 'image/png', 3119095, '2026-05-04 02:55:06', '2026-05-04 02:55:06'),
(13, 'who-we-are.webp', 'who-we-are.jpg', 'uploads/05.2026/who-we-are.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/who-we-are.webp', 'image/jpeg', 83153, '2026-05-04 02:55:07', '2026-05-04 02:55:07'),
(15, 'yilmaz-pic-1.webp', 'yilmaz-pic.jpeg', 'uploads/05.2026/yilmaz-pic-1.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/yilmaz-pic-1.webp', 'image/jpeg', 11265, '2026-05-04 03:32:19', '2026-05-04 03:32:19'),
(16, 'logo.webp', 'logo.png', 'uploads/05.2026/logo.webp', 'http://127.0.0.1:8000/storage/uploads/05.2026/logo.webp', 'image/png', 520256, '2026-05-04 03:32:29', '2026-05-04 03:32:29'),
(17, 'landpage.webp', 'landpage.gif', 'uploads/05.2026/landpage-5.gif', 'http://127.0.0.1:8000/storage/uploads/05.2026/landpage-5.gif', 'image/gif', 18856306, '2026-05-04 03:45:15', '2026-05-07 07:23:44');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `job_batches`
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
-- Tablo için tablo yapısı `menus`
--

CREATE TABLE `menus` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('static','dynamic') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dynamic',
  `page_id` bigint UNSIGNED DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `menus`
--

INSERT INTO `menus` (`id`, `title`, `slug`, `type`, `page_id`, `url`, `parent_id`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Home', 'home', 'dynamic', 2, NULL, NULL, 0, 1, '2026-05-04 09:18:35', '2026-05-22 08:29:05'),
(2, 'About Us', 'about-us', 'dynamic', 3, NULL, 4, 0, 1, '2026-05-04 09:19:31', '2026-05-22 08:29:05'),
(3, 'Features', 'features', 'dynamic', 4, NULL, NULL, 1, 1, '2026-05-04 09:19:50', '2026-05-22 08:29:05'),
(4, 'Applications', 'applications', 'dynamic', 5, NULL, NULL, 2, 1, '2026-05-04 09:20:08', '2026-05-22 08:29:05'),
(5, 'Contact', 'contact', 'dynamic', 1, NULL, 4, 1, 1, '2026-05-04 09:20:22', '2026-05-22 08:29:05');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_26_070633_create_personal_access_tokens_table', 1),
(5, '2026_04_03_000000_create_pages_table', 1),
(6, '2026_04_03_071445_create_menus_table', 1),
(7, '2026_04_06_071438_create_files_table', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pages`
--

CREATE TABLE `pages` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('dynamic','static') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dynamic',
  `data` json DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `template` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `type`, `data`, `content`, `template`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Contact', 'contact', 'static', '{\"hero\": {\"text\": \"Have questions about FlexAir technology or need a custom solution for your facility? Our team of experts is ready to help you breathe cleaner air.\", \"title\": \"Get in Touch\"}, \"contact\": {\"email\": \"info@flexairtechnologies.co.uk\", \"phone\": \"+44 7754 796300\", \"address\": \"WH208, Weatherill House, New South Quarter, Croydon, CR0 4WF. United Kingdom\", \"map_embed\": \"https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d768.5784538601821!2d-0.11677178098067201!3d51.37395596202237!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sWH208%2C%20Weatherill%20House%2C%20New%20South%20Quarter%2C%20Croydon%2C%20CR0%204WF.%20United%20Kingdom!5e1!3m2!1str!2str!4v1775989889746!5m2!1str!2str\"}}', NULL, 'contact', 1, '2026-04-28 04:59:21', '2026-04-28 08:26:20'),
(2, 'Home', 'home', 'dynamic', '{\"hero\": {\"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/landpage-5.gif\", \"title\": \"We don\'t just filter air — we wash it, separate it, purify it and return it clean.\", \"bullets\": [\"Will reduce airborne infection risk\", \"Provide dual-stage purification (water + filtration)\", \"Is a portable, plug-and-operate device\"], \"btn1_url\": \"#features\", \"btn2_url\": \"#contact\", \"subtitle\": \"FlexAir: High-Pressure Dual-Stage Air Washing & Active Filtration System\", \"btn1_text\": \"How It Works\", \"btn2_text\": \"Contact Us\", \"description\": \"FlexAir is a dual-stage air washing system that captures and cleans polluted indoor air using water-washing, high-pressure separation, and active filtration. Designed for hospitals, clinics, care homes, and sensitive indoor environments. Our product:\"}, \"about_section\": {\"text\": \"FlexAir is a portable device about a meter tall designed to clean the air of indoor environments. It uses High-Pressure Dual-Stage Air Washing & an Active Filtration System to remove debris and other small particles from the air—something standard ventilation systems do not.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/logo.webp\", \"heading\": \"Who We Are\"}, \"target_section\": {\"heading\": \"Our target audience are:\", \"targets\": [{\"emoji\": \"🏨\", \"title\": \"Hospitals & Clinics\"}, {\"emoji\": \"🏡\", \"title\": \"Care Homes\"}, {\"emoji\": \"🏋️\", \"title\": \"Gyms & Fitness Centers\"}, {\"emoji\": \"🏣\", \"title\": \"Offices & Commercial Buildings\"}, {\"emoji\": \"🏫\", \"title\": \"Schools & Public Spaces\"}]}, \"features_section\": {\"cards\": [{\"icon\": \"flask\", \"text\": \"Equipped with high-pressure water spray nozzles and HEPA/Carbon filters to eliminate aerosols, allergens, and harmful gases.\", \"title\": \"High-Pressure Washing\"}, {\"icon\": \"lightning\", \"text\": \"A dual-chamber pressurized system that combines water-based washing with active filtration to remove dust, smoke, and micro-particles.\", \"title\": \"Professional-Grade Purification\"}, {\"icon\": \"shield\", \"text\": \"Integrated electronic sensor unit tracks air quality in real-time, ensuring environmental health standards are always met.\", \"title\": \"Smart Sensor Monitoring\"}], \"bullets\": [{\"text\": \"Professional tech brought to homes, workplaces, and public buildings.\", \"title\": \"Hospital-Grade Purification\"}, {\"text\": \"Systems designed specifically to protect health and support clean breathing.\", \"title\": \"Human Health First\"}, {\"text\": \"High-end engineering made accessible for every environment.\", \"title\": \"Reliable & Affordable\"}, {\"text\": \"Effective engineering to significantly help reduce airborne contamination.\", \"title\": \"Risk Reduction\"}], \"heading\": \"Why FlexAir?\", \"subtext\": \"Sanitising air where it is needed most, FlexAir exists to create cleaner and safer indoor spaces. Our mission is to bring hospital-grade purification to your everyday environment.\"}}', NULL, 'home', 1, '2026-04-28 08:26:20', '2026-05-22 02:43:45'),
(3, 'About Us', 'about', 'dynamic', '{\"hero\": {\"text\": \"FlexAir is a portable device about a meter tall designed to clean the air of indoor environments. It uses High-Pressure Dual-Stage Air Washing & an Active Filtration System to remove debris and other small particles from the air something standard ventilation systems do not.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/who-we-are.webp\", \"heading\": \"What is FlexAir\"}, \"team\": {\"member\": {\"bio\": \"Background in Engineering-focused product development, air purification systems, applied R&D and prototyping.\", \"name\": \"Yılmaz Tatar\", \"photo\": \"http://127.0.0.1:8000/storage/uploads/05.2026/yilmaz-pic-1.webp\", \"title\": \"Founder & Product Developer\"}, \"heading\": \"Our team\", \"subtext\": \"We have a small team of professional qualified engineers, chemists and designers working to make FlexAir the best product it can be.\"}, \"mission\": {\"text\": \"FlexAir exists to create cleaner and safer indoor spaces. Our goal is to bring hospital-grade purification to everyday locations using simple and effective engineering that everyone can use.\", \"quote\": \"To improve indoor air quality for every environment by designing professional, reliable and affordable air purification systems that protect human health, support clean breathing, and help reduce airborne contamination.\", \"heading\": \"Our mission\", \"targets\": [\"workplaces\", \"homes\", \"care homes\", \"public buildings\"]}}', NULL, 'about', 1, '2026-04-28 08:26:20', '2026-05-21 04:16:19'),
(4, 'Features', 'features', 'dynamic', '{\"hero\": {\"title\": \"Clean Air Is No Longer a Dream. It\'s a Standard.\", \"images\": [\"http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-kapagi-3.webp\", \"http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-ic-2.webp\", \"http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-kapagi-2.webp\", \"http://127.0.0.1:8000/storage/uploads/05.2026/havalandirma-ic.webp\"], \"bullets\": [\"High Pressure Dual-Stage Air Washing & Active Filtration System\", \"Is a Professional-Grade Environmental Health Device.\", \"Made for: Hospitals, Care Homes, Gyms, Offices, Homes, Commercial Sites\"], \"subtitle\": \"FlexAir removes what current systems leave behind.\", \"description\": \"FlexAir is a professional air purification device that combines water-based air washing, high-pressure aerosol removal, and active filtration inside a dual-chamber pressurized body.\"}, \"advantages\": [\"High-pressure dual washing system.\", \"Strong performance for real environments.\", \"High-Pressure Spray Nozzle Technology.\", \"Replaceable filters and low running cost.\", \"Modular design for mass production.\"], \"process_steps\": [{\"step\": 1, \"text\": \"High-pressure fan pulls contaminated air inside the first chamber.\", \"title\": \"Air Intake\"}, {\"step\": 2, \"text\": \"A 360° spray ring washes the air; heavy particles, dust, smoke and aerosols drop into the water.\", \"title\": \"Water Washing Chamber\"}, {\"step\": 3, \"text\": \"Separated water and particle mixture falls into the base tank. Cleaned air rises to second chamber.\", \"title\": \"Dual-Stage Separation\"}, {\"step\": 4, \"text\": \"The air passes through replaceable carbon + fiber filters to remove odours, chemicals, TVOC, etc.\", \"title\": \"Active Filtration Stage\"}, {\"step\": 5, \"text\": \"Treated and refreshed air is pushed back to the room with balanced pressure and reduced noise.\", \"title\": \"Final Air Output\"}, {\"step\": 6, \"text\": \"PM2.5, TVOC, humidity, and temperature sensors update and are displayed digitally.\", \"title\": \"Sensor & Monitoring Unit\"}]}', NULL, 'features', 1, '2026-04-28 08:26:20', '2026-05-21 04:17:32'),
(5, 'Applications', 'applications', 'dynamic', '{\"hero\": {\"text\": \"We strive to improve indoor air quality for every environment by designing professional, reliable and affordable air purification systems that protect human health, support clean breathing, and help reduce airborne contamination.\", \"title\": \"FlexAir is more than just for home\"}, \"applications\": [{\"text\": \"Designed for sensitive environments. Reduces airborne bacteria, viruses, odours, chemical traces, and improves patient & staff breathing safety.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/hospital.webp\", \"title\": \"Hospitals\"}, {\"text\": \"Supports elderly breathing health by lowering dust, allergens, and airborne contaminants. Provides a cleaner, fresher and safer indoor atmosphere.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/carehouse.webp\", \"title\": \"Care homes\"}, {\"text\": \"Controls sweat odours, humidity particles, and dust from high foot traffic. Keeps training areas fresh during heavy usage hours.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/supermarket.webp\", \"title\": \"Gyms & fitness centres\"}, {\"text\": \"Improves air quality around open food, storage and busy checkout areas. Reduces dust, odours, ventilation residue and aerosol particles.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/supermarket.webp\", \"title\": \"Super markets\"}, {\"text\": \"Cleaner shared workspace air = better comfort, focus and productivity. Reduces VOCs, dust and stale ventilation air.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/office.webp\", \"title\": \"Offices\"}, {\"text\": \"Supports student & teacher well-being. Manages germs, chalk dust, odours and crowded room air contamination.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/school.webp\", \"title\": \"Schools\"}, {\"text\": \"Ideal for families, allergy sufferers and pet owners. Reduces dust, humidity particles, cooking odours and improves daily indoor breathing quality.\", \"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/home.webp\", \"title\": \"Homes\"}]}', NULL, 'applications', 1, '2026-04-28 08:26:20', '2026-05-21 04:25:37'),
(9, 'deneme', 'deneme', 'dynamic', '{\"sections\": [{\"data\": {\"image\": \"http://127.0.0.1:8000/storage/uploads/05.2026/logo.webp\", \"title\": \"Referanslarımız\", \"btn_url\": null, \"bullets\": [], \"btn_text\": null, \"subtitle\": \"bizi tercih edenler.\", \"description\": \"Flexair heryerde tercih konusu.\"}, \"type\": \"hero\", \"enabled\": true}, {\"data\": {\"dark\": true, \"items\": [{\"icon\": \"check\", \"text\": \"şirketi\", \"title\": \"bb\"}, {\"icon\": \"check\", \"text\": \"Firması\", \"title\": \"cc\"}, {\"icon\": \"check\", \"text\": \"ghghghgh\", \"title\": \"gh\"}], \"heading\": null, \"subtext\": \"şirketler\"}, \"type\": \"cards\", \"enabled\": true}, {\"data\": {\"heading\": \"ekibimiz\", \"members\": [{\"bio\": \"dfgdfgdfg\", \"name\": \"yusuf\", \"photo\": \"http://127.0.0.1:8000/storage/uploads/05.2026/logo.webp\", \"title\": \"mühendis\"}], \"subtext\": \"mühendis ve elektrisyenler\"}, \"type\": \"team\", \"enabled\": true}, {\"data\": {\"items\": [\"http://127.0.0.1:8000/storage/uploads/05.2026/hospital.webp\", \"http://127.0.0.1:8000/storage/uploads/05.2026/home.webp\", \"http://127.0.0.1:8000/storage/uploads/05.2026/home.webp\", \"http://127.0.0.1:8000/storage/uploads/05.2026/gym.webp\", \"http://127.0.0.1:8000/storage/uploads/05.2026/office.webp\"], \"heading\": null}, \"type\": \"images\", \"enabled\": true}]}', NULL, 'default', 1, '2026-05-14 05:04:52', '2026-05-22 04:46:45');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sessions`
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
-- Tablo döküm verisi `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('DktgIOz55w88hCJCDO7F6OcAh1yjomlXEirrfbYK', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJVT1pSdFpJOTVPdVZMTURNMWs3RjBlRWE4MlBjbFo3YkJYMDM2dFhpIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbWVudXMiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1779453413),
('N0A5vCHbsi65nU0gqHO4FAlMR5bpSzMBQwhRYOKe', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'eyJfdG9rZW4iOiJTajU5Q1hwS0pKV2lqdGVwbzlaaU1jWE5xSWxvQW1PYmNXaWR5WkJZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mZWF0dXJlcyIsInJvdXRlIjpudWxsfSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1779453414);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@airflex.com', NULL, '$2y$12$KSWbkVOpMPSWdv5zgh9K1eOQ0HZrynvF6HBig8L77PM0yYQ/i4WdS', NULL, '2026-04-28 04:58:57', '2026-04-28 04:58:57');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Tablo için indeksler `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Tablo için indeksler `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Tablo için indeksler `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Tablo için indeksler `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menus_slug_unique` (`slug`),
  ADD KEY `menus_page_id_foreign` (`page_id`),
  ADD KEY `menus_parent_id_foreign` (`parent_id`);

--
-- Tablo için indeksler `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Tablo için indeksler `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Tablo için indeksler `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Tablo için indeksler `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Tablo için AUTO_INCREMENT değeri `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Tablo için AUTO_INCREMENT değeri `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `menus_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
