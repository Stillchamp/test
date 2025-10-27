-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql104.infinityfree.com
-- Generation Time: Oct 22, 2025 at 08:30 PM
-- Server version: 11.4.7-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40115441_game`
--

-- --------------------------------------------------------

--
-- Table structure for table `beneficiaries`
--

CREATE TABLE `beneficiaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `lga` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `school` varchar(255) DEFAULT NULL,
  `school_address` varchar(255) DEFAULT NULL,
  `class_level` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `award_type` varchar(255) DEFAULT NULL,
  `scholarship_amount` decimal(12,2) DEFAULT NULL,
  `application_year` int(11) DEFAULT NULL,
  `current_year` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'Active',
  `guardian` varchar(255) DEFAULT NULL,
  `guardian_contact` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_05_074040_create_personal_access_tokens_table', 1),
(5, '2025_10_05_000000_create_beneficiaries_table', 2),
(6, '2025_10_05_000001_add_current_year_to_beneficiaries_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 2, 'api', '509f6fbdd3d3a692f77f7aa7963b48a3ab6bd6cac75986fb56d7a4240be59483', '[\"*\"]', NULL, NULL, '2025-10-05 07:31:06', '2025-10-05 07:31:06'),
(4, 'App\\Models\\User', 2, 'api', 'c8be303da74c4baf56207a92ca52a960c8cb2a7aace700aeef750dcc0f928684', '[\"*\"]', '2025-10-06 14:33:38', NULL, '2025-10-05 07:59:29', '2025-10-06 14:33:38'),
(5, 'App\\Models\\User', 2, 'api', '74e488e372c609ec72d1afbdc492560c067beda9a55cf857a5a5be6bd136a371', '[\"*\"]', NULL, NULL, '2025-10-18 14:59:13', '2025-10-18 14:59:13'),
(6, 'App\\Models\\User', 2, 'api', '1761b40afc94b90893032cb305776ff10d0ea35a1363494fa7368a1aa1a054dc', '[\"*\"]', NULL, NULL, '2025-10-18 14:59:24', '2025-10-18 14:59:24'),
(7, 'App\\Models\\User', 2, 'api', '0aae0c53aeb1ba1db867893091305530499ee1f5b3e7af67242c6504b9533cf8', '[\"*\"]', NULL, NULL, '2025-10-18 15:10:00', '2025-10-18 15:10:00'),
(8, 'App\\Models\\User', 2, 'api', 'fcaf96312ab0156f6e81bb63a858e1a8e6b7d22523aca89e724fabe0834f5b1b', '[\"*\"]', NULL, NULL, '2025-10-18 15:30:05', '2025-10-18 15:30:05'),
(9, 'App\\Models\\User', 2, 'api', 'ebfdce5a53a522ac0b075908f360423687985c7716cbcfe411591cfb5062dd57', '[\"*\"]', NULL, NULL, '2025-10-18 15:30:59', '2025-10-18 15:30:59'),
(10, 'App\\Models\\User', 2, 'api', '19ddd5f139071b9efb2d0cdd78c083c00d8bfb78d5642be679a625d018282d37', '[\"*\"]', NULL, NULL, '2025-10-18 15:34:54', '2025-10-18 15:34:54'),
(11, 'App\\Models\\User', 2, 'api', '0ad402380b80ee281fe02d4897f7ca0adf575977e98d0390df9c478daff97400', '[\"*\"]', NULL, NULL, '2025-10-18 16:36:12', '2025-10-18 16:36:12'),
(12, 'App\\Models\\User', 2, 'api', 'ad5b2e85b584a95cf5b2caa31c7736fc20acb3713ed16d4aa5334505940edd35', '[\"*\"]', NULL, NULL, '2025-10-18 16:36:40', '2025-10-18 16:36:40'),
(13, 'App\\Models\\User', 2, 'api', '59f7df6103774b4bf18e1306eaec47c1948035e17103126392ba8cabd0247ebe', '[\"*\"]', NULL, NULL, '2025-10-18 16:50:52', '2025-10-18 16:50:52'),
(14, 'App\\Models\\User', 2, 'api', 'bc2b1f03a741ad4bf267769226f0316ed0b995c30036cbbf4517cbc4e0cf8175', '[\"*\"]', NULL, NULL, '2025-10-18 17:04:38', '2025-10-18 17:04:38'),
(15, 'App\\Models\\User', 2, 'api', 'f9bff5ab100daaaafacafb407e64e3a6f75be5efc91d6fdbc75cd5cfb49e0d40', '[\"*\"]', NULL, NULL, '2025-10-18 17:14:42', '2025-10-18 17:14:42');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('22j2XcberM5MzclXJy9EC52vXKwq6nxWfEQSZuTY', NULL, '98.97.79.98', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMjNZNUU5bktjTXAyVjFrV3FnNndSTVRrMFFWYUhDVDZ3TFlvdEpYTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly93d3cuZ2FtZXAuZ3JlYXQtc2l0ZS5uZXQvaW5kZXgucGhwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1759973077),
('2T8vMdFYXAjMhssGJmJH3egmav7vmqBRaGAnnFkm', NULL, '98.97.79.98', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiemNqZWpSVHltNjlJV0xNU0tONE5aU2J1WWNod0xYYng5eEV1OGl6ViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vZ2FtZXAuZ3JlYXQtc2l0ZS5uZXQvY2xlYXItY2FjaGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1759979923),
('CNtLmXekZirxXEqBZRAobkqOVHv24hGjNkdMqNge', NULL, '102.88.115.157', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.4 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.4 facebookexternalhit/1.1 Facebot Twitterbot/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWHBtWmVjd3ZNVlFMc3JEVkFnWWNpaGh1T042TG14VUw5eGZjMzhSaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2FtZXAuZ3JlYXQtc2l0ZS5uZXQvaW5kZXgucGhwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1760425173),
('CsxOATyOC9CAXgsmvAMXcqzaH6u6vG031NxDlBBl', NULL, '102.91.92.31', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.4 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.4 facebookexternalhit/1.1 Facebot Twitterbot/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3BvUW4yanFwMXRVN1UyTVQyb0hpbGxQR2JuRnFIRGp4VU1xUnFiSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2FtZXAuZ3JlYXQtc2l0ZS5uZXQvaW5kZXgucGhwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1759997219),
('CxbfMuxW4YzcgXgW7JmARAlWSinoVptN7LJ8Fk1e', NULL, '102.88.109.93', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.4 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.4 facebookexternalhit/1.1 Facebot Twitterbot/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDJrU3ZPM0NpQXZCYXU2UE9pWVBuWjE4NUlNQkdWR21DQ0N3UmFNSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2FtZXAuZ3JlYXQtc2l0ZS5uZXQvaW5kZXgucGhwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1760216120),
('DOhHyomaexigJcmPKQYKCet1kTK0SUAUbsk9kMhK', NULL, '197.211.59.129', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.6 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicHptMjVVaG1iNTkxbnIwd0U3Sm9GR2d5MDdzR3pMbkxUNk9sdG9odyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZ2FtZXMuaW5maW5pdHlmcmVlLm1lLz9pPTEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1760733901),
('EQ9unlmSn7w6yW2yGBAPHfxDiuLDhiFSKVL4rf5u', NULL, '197.211.59.129', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.6 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoielNXMFhYaUxobURRbThBcm1sVndDeGFkRU5Eclp2VmxTWXZBdm1HMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vZ2FtZXAuaW5maW5pdHlmcmVlYXBwLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1760708453),
('lc81ZJYL3e0q2vaU5h2NT2nMDcR878a5FVgYSB8l', NULL, '197.211.59.194', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.6 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicmc5SVJ6Z0dVUjRBY3pFVFhWUzVSeXlyMFp6MUppRHpqQWE1VHFBNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZ2FtZXMuaW5maW5pdHlmcmVlLm1lLz9pPTIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1760770448),
('WWuC6rAE1w5XXExgJzkEWrspgKBVwIV2VXfiRWH8', NULL, '197.211.59.129', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.6 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGQzS0VsTDVNY015QURnSnA2b2pOdGszS0d3ZGlqejNKdGhuN2dXRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZ2FtZXMuaW5maW5pdHlmcmVlLm1lLz9pPTEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1760723619),
('ZCOiJ5JkQBkmiPSgTz4aVpKahxmafBAo7b08tEK4', NULL, '102.89.68.22', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.4 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.4 facebookexternalhit/1.1 Facebot Twitterbot/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY0s1M2VxVWk5SzN4T2dLa1kxQ3JSOElpcmkxZkpkeEtNVEdtN3hKYiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2FtZXAuZ3JlYXQtc2l0ZS5uZXQvaW5kZXgucGhwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1760211520);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2025-10-05 07:18:25', '$2y$12$kcNYZku/O0r0hHsDAR9v1eedf8QZjL3IAB3Qt7KZCNJjcopEil71u', 'irN6ohFnHh', '2025-10-05 07:18:26', '2025-10-05 07:18:26'),
(2, 'Demo Admin', 'akindehinisiaka@gmail.com', NULL, '$2y$12$dKuqLnBfW84owRXvaLphReHk5aFA9Xfc1T.ZP0aYLb0r8vAYDGT0u', NULL, '2025-10-05 07:18:26', '2025-10-05 07:18:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `beneficiaries_name_index` (`name`),
  ADD KEY `beneficiaries_email_index` (`email`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
