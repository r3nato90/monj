-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 14, 2026 at 05:43 AM
-- Server version: 10.11.10-MariaDB-log
-- PHP Version: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `saudbr`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_auth`
--

CREATE TABLE `admin_auth` (
  `id` int(11) NOT NULL DEFAULT 1,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `admin_auth`
--

INSERT INTO `admin_auth` (`id`, `password_hash`, `created_at`) VALUES
(1, '87417bb7c419c5aad98d7932d8016be75d41396f660dbaabf96ad6469d56e0df', '2026-01-13 02:56:38');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `name`, `password_hash`, `created_at`) VALUES
(1, 'pedro', 'f2ae844de75e2853ea3c6a2a07444e5b1ffab75af71d0ff909f5e9a5bbfe2323', '2026-01-13 04:51:48');

-- --------------------------------------------------------

--
-- Table structure for table `api_cpf_config`
--

CREATE TABLE `api_cpf_config` (
  `id` int(11) NOT NULL,
  `provider` varchar(50) DEFAULT 'postman',
  `api_url` varchar(255) NOT NULL,
  `api_key` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `api_cpf_config`
--

INSERT INTO `api_cpf_config` (`id`, `provider`, `api_url`, `api_key`, `ativo`, `created_at`) VALUES
(5, 'hubdev', 'hubdev.com.br/api/cpf', '194001880LFywrzbpag350264512', 1, '2026-01-13 21:38:38');

-- --------------------------------------------------------

--
-- Table structure for table `api_cpf_logs`
--

CREATE TABLE `api_cpf_logs` (
  `id` int(11) NOT NULL,
  `admin` varchar(100) DEFAULT NULL,
  `endpoint` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `api_cpf_logs`
--

INSERT INTO `api_cpf_logs` (`id`, `admin`, `endpoint`, `created_at`) VALUES
(1, 'admin', 'https://api.consultacpf.com.br/api/cpf', '2026-01-13 21:22:00');

-- --------------------------------------------------------

--
-- Table structure for table `financial_tokens`
--

CREATE TABLE `financial_tokens` (
  `id` int(11) NOT NULL,
  `service` varchar(50) DEFAULT NULL,
  `token` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `financial_tokens`
--

INSERT INTO `financial_tokens` (`id`, `service`, `token`, `created_at`) VALUES
(1, 'UTMFY', NULL, '2026-01-13 04:10:52'),
(2, 'WishPag', NULL, '2026-01-13 04:10:52'),
(3, 'BsPay', NULL, '2026-01-13 04:10:52'),
(4, 'Versell', NULL, '2026-01-13 04:10:52'),
(5, 'PixUp', NULL, '2026-01-13 04:10:52');

-- --------------------------------------------------------

--
-- Table structure for table `gateway_metrics`
--

CREATE TABLE `gateway_metrics` (
  `id` int(11) NOT NULL,
  `gateway` varchar(30) DEFAULT NULL,
  `success` int(11) DEFAULT 0,
  `fail` int(11) DEFAULT 0,
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gateway_sales`
--

CREATE TABLE `gateway_sales` (
  `id` bigint(20) NOT NULL,
  `gateway` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gateway_sla`
--

CREATE TABLE `gateway_sla` (
  `id` bigint(20) NOT NULL,
  `gateway` varchar(30) DEFAULT NULL,
  `success` tinyint(1) DEFAULT NULL,
  `latency_ms` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gateway_tokens`
--

CREATE TABLE `gateway_tokens` (
  `id` int(11) NOT NULL,
  `provider` varchar(50) NOT NULL COMMENT 'wishpag | utmify',
  `token_name` varchar(100) NOT NULL,
  `token_value` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ip_blocks`
--

CREATE TABLE `ip_blocks` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `attempts` int(11) DEFAULT 0,
  `blocked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateways`
--

CREATE TABLE `payment_gateways` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `code` varchar(30) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 0,
  `config` longtext DEFAULT NULL,
  `environment` varchar(20) DEFAULT 'production'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `payment_gateways`
--

INSERT INTO `payment_gateways` (`id`, `name`, `code`, `active`, `config`, `environment`) VALUES
(6, 'WishPag', 'wishpag', 1, '{\"company_id\":\"c3804d7b-113c-4af5-afb5-62b4ac996230\",\"secret_key\":\"sk_live_3zOdpZ93f59cWdShsfx1JhNPR3rbZt94uG25B1ip57aatGua\"}', 'production'),
(7, 'BsPay', 'bspay', 0, NULL, 'production'),
(8, 'Versell', 'versell', 0, NULL, 'production'),
(9, 'PixUp', 'pixup', 0, '{}', 'production');

-- --------------------------------------------------------

--
-- Table structure for table `pixels`
--

CREATE TABLE `pixels` (
  `id` int(11) NOT NULL,
  `provider` enum('META','UTMFY') DEFAULT NULL,
  `pixel_id` varchar(100) DEFAULT NULL,
  `access_token` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pixel_logs`
--

CREATE TABLE `pixel_logs` (
  `id` bigint(20) NOT NULL,
  `platform` varchar(30) DEFAULT NULL,
  `event_name` varchar(50) DEFAULT NULL,
  `payload` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pixup_logs`
--

CREATE TABLE `pixup_logs` (
  `id` bigint(20) NOT NULL,
  `event` varchar(50) DEFAULT NULL,
  `payload` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proxy_cache`
--

CREATE TABLE `proxy_cache` (
  `id` int(11) NOT NULL,
  `proxy` varchar(100) DEFAULT NULL,
  `latency_ms` int(11) DEFAULT NULL,
  `failures` int(11) DEFAULT 0,
  `last_check` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rate_limits`
--

CREATE TABLE `rate_limits` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `hits` int(11) DEFAULT 0,
  `last_hit` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`key`, `value`) VALUES
('cpf_http_method', 'GET'),
('meta_pixel_id', '2008114370045869'),
('proxy_enabled', '1');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` bigint(20) NOT NULL,
  `level` enum('INFO','WARNING','ERROR','SECURITY') DEFAULT 'INFO',
  `action` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `context` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `system_logs`
--

INSERT INTO `system_logs` (`id`, `level`, `action`, `message`, `context`, `ip_address`, `user_agent`, `file`, `created_at`) VALUES
(1, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '177.120.250.240', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 03:40:52'),
(2, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '177.120.250.240', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 04:34:07'),
(3, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 04:59:50'),
(4, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 04:59:53'),
(5, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 04:59:56'),
(6, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 05:00:13'),
(7, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 05:00:15'),
(8, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 05:00:17'),
(9, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 05:00:21'),
(10, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 05:00:38'),
(11, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 05:01:02'),
(12, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '177.120.250.240', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 06:57:18'),
(13, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '177.120.250.240', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 12:42:53'),
(14, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 12:49:09'),
(15, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '177.120.250.240', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 20:37:11'),
(16, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '177.120.250.240', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 20:56:43'),
(17, 'SECURITY', 'admin_login_fail', 'Senha inválida', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 21:02:56'),
(18, 'SECURITY', 'admin_login', 'Login efetuado', '[]', '187.123.10.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/www/wwwroot/saudebrasil.online/admin/login.php', '2026-01-13 21:03:05');

-- --------------------------------------------------------

--
-- Table structure for table `token_history`
--

CREATE TABLE `token_history` (
  `id` int(11) NOT NULL,
  `service` varchar(50) DEFAULT NULL,
  `old_token` text DEFAULT NULL,
  `new_token` text DEFAULT NULL,
  `changed_by` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tracking_logs`
--

CREATE TABLE `tracking_logs` (
  `id` bigint(20) NOT NULL,
  `provider` enum('meta','utmfy') DEFAULT NULL,
  `event_name` varchar(100) DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`response`)),
  `status` enum('success','error') DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `campaign` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tracking_pixels`
--

CREATE TABLE `tracking_pixels` (
  `id` int(11) NOT NULL,
  `platform` varchar(30) DEFAULT NULL,
  `pixel_id` varchar(100) DEFAULT NULL,
  `access_token` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tracking_utmfy`
--

CREATE TABLE `tracking_utmfy` (
  `id` int(11) NOT NULL,
  `api_token` varchar(255) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utmfy_logs`
--

CREATE TABLE `utmfy_logs` (
  `id` bigint(20) NOT NULL,
  `order_id` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `request_payload` longtext DEFAULT NULL,
  `response_payload` longtext DEFAULT NULL,
  `http_code` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utmify_config`
--

CREATE TABLE `utmify_config` (
  `id` int(11) NOT NULL,
  `platform_name` varchar(100) NOT NULL,
  `api_token` text NOT NULL,
  `is_test` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utmify_logs`
--

CREATE TABLE `utmify_logs` (
  `id` int(11) NOT NULL,
  `order_id` varchar(100) DEFAULT NULL,
  `payload` longtext DEFAULT NULL,
  `response` longtext DEFAULT NULL,
  `http_code` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `webhook_signatures`
--

CREATE TABLE `webhook_signatures` (
  `id` int(11) NOT NULL,
  `gateway` varchar(30) DEFAULT NULL,
  `secret` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_auth`
--
ALTER TABLE `admin_auth`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `api_cpf_config`
--
ALTER TABLE `api_cpf_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `api_cpf_logs`
--
ALTER TABLE `api_cpf_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `financial_tokens`
--
ALTER TABLE `financial_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gateway_metrics`
--
ALTER TABLE `gateway_metrics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gateway_sales`
--
ALTER TABLE `gateway_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gateway_sla`
--
ALTER TABLE `gateway_sla`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gateway_tokens`
--
ALTER TABLE `gateway_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ip_blocks`
--
ALTER TABLE `ip_blocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pixels`
--
ALTER TABLE `pixels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pixel_logs`
--
ALTER TABLE `pixel_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pixup_logs`
--
ALTER TABLE `pixup_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `proxy_cache`
--
ALTER TABLE `proxy_cache`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rate_limits`
--
ALTER TABLE `rate_limits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `token_history`
--
ALTER TABLE `token_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tracking_logs`
--
ALTER TABLE `tracking_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tracking_pixels`
--
ALTER TABLE `tracking_pixels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `platform` (`platform`);

--
-- Indexes for table `tracking_utmfy`
--
ALTER TABLE `tracking_utmfy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utmfy_logs`
--
ALTER TABLE `utmfy_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utmify_config`
--
ALTER TABLE `utmify_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utmify_logs`
--
ALTER TABLE `utmify_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `webhook_signatures`
--
ALTER TABLE `webhook_signatures`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `api_cpf_config`
--
ALTER TABLE `api_cpf_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `api_cpf_logs`
--
ALTER TABLE `api_cpf_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `financial_tokens`
--
ALTER TABLE `financial_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gateway_metrics`
--
ALTER TABLE `gateway_metrics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gateway_sales`
--
ALTER TABLE `gateway_sales`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gateway_sla`
--
ALTER TABLE `gateway_sla`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gateway_tokens`
--
ALTER TABLE `gateway_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ip_blocks`
--
ALTER TABLE `ip_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pixels`
--
ALTER TABLE `pixels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pixel_logs`
--
ALTER TABLE `pixel_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pixup_logs`
--
ALTER TABLE `pixup_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `proxy_cache`
--
ALTER TABLE `proxy_cache`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rate_limits`
--
ALTER TABLE `rate_limits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `token_history`
--
ALTER TABLE `token_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tracking_logs`
--
ALTER TABLE `tracking_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tracking_pixels`
--
ALTER TABLE `tracking_pixels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tracking_utmfy`
--
ALTER TABLE `tracking_utmfy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utmfy_logs`
--
ALTER TABLE `utmfy_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utmify_config`
--
ALTER TABLE `utmify_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utmify_logs`
--
ALTER TABLE `utmify_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `webhook_signatures`
--
ALTER TABLE `webhook_signatures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
