-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2026 at 11:30 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_cards_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cards`
--

CREATE TABLE `cards` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` longtext NOT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `custom_color` varchar(20) DEFAULT NULL,
  `custom_font` varchar(100) DEFAULT NULL,
  `extra_details` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','sent') DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cards`
--

INSERT INTO `cards` (`id`, `user_id`, `template_id`, `title`, `message`, `event_date`, `event_time`, `venue`, `custom_color`, `custom_font`, `extra_details`, `status`, `admin_note`, `created_at`, `approved_at`) VALUES
(1, 2, 1, 'karibu katika sherehe ya yangu ya graduations', 'ujumbe huu mpelekee flani', '2026-06-29', '01:23:00', 'iaa main campus', '#db9595', NULL, 'njoo  na kadi hii', 'approved', NULL, '2026-06-29 10:24:42', '2026-06-29 10:28:43'),
(2, 3, 1, 'kadi ya gradiations', 'ujumbe kuhusu mahafali yangu ya 2026', '2026-06-29', '03:35:00', 'iaa main campus', '#3484ad', NULL, 'njoo na kazi hii', 'pending', NULL, '2026-06-29 12:36:38', NULL),
(3, 3, 2, 'karibu katika harusi yangu', 'itakayofanyika katika ukunbi wa hotel ya sehemu flani', '2026-12-29', '03:44:00', 'iaa main campus', '#1e8a61', NULL, 'njoo na card hii', 'sent', NULL, '2026-06-29 12:46:14', '2026-06-29 17:06:44');

-- --------------------------------------------------------

--
-- Table structure for table `card_templates`
--

CREATE TABLE `card_templates` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` enum('graduation','wedding','birthday','anniversary','baby_shower','funeral','other') NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `background_color` varchar(20) DEFAULT '#ffffff',
  `accent_color` varchar(20) DEFAULT '#gold',
  `font_family` varchar(100) DEFAULT 'Georgia',
  `template_html` longtext NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `card_templates`
--

INSERT INTO `card_templates` (`id`, `name`, `category`, `thumbnail`, `background_color`, `accent_color`, `font_family`, `template_html`, `is_active`, `created_at`) VALUES
(1, 'Classic Graduation', 'graduation', 'grad_classic.jpg', '#1a237e', '#ffd700', 'Georgia', '<div class=\"card-wrap\" style=\"background: linear-gradient(135deg, {{bg_color}}, #0d47a1); color:#fff; padding:50px; text-align:center; border-radius:16px; font-family:{{font}};\">\r\n  <div style=\"font-size:60px; margin-bottom:10px;\">🎓</div>\r\n  <h1 style=\"font-size:2.5rem; color:{{accent}}; margin-bottom:5px;\">CONGRATULATIONS</h1>\r\n  <p style=\"font-size:1.1rem; opacity:0.9; margin-bottom:20px;\">{{title}}</p>\r\n  <div style=\"border:2px solid {{accent}}; padding:25px; border-radius:12px; margin:20px 0;\">\r\n    <p style=\"font-size:1rem; line-height:1.8;\">{{message}}</p>\r\n  </div>\r\n  <p style=\"color:{{accent}}; font-size:0.9rem;\">📅 {{event_date}} &nbsp;|&nbsp; 📍 {{venue}}</p>\r\n</div>', 1, '2026-06-29 10:16:44'),
(2, 'Elegant Wedding', 'wedding', 'wedding_elegant.jpg', '#fce4ec', '#c2185b', 'Playfair Display', '<div class=\"card-wrap\" style=\"background: linear-gradient(135deg, {{bg_color}}, #fff); color:#4a0030; padding:50px; text-align:center; border-radius:16px; font-family:{{font}}; border:3px double {{accent}};\">\r\n  <div style=\"font-size:50px; margin-bottom:10px;\">💍</div>\r\n  <p style=\"color:{{accent}}; font-size:0.9rem; letter-spacing:4px; text-transform:uppercase;\">You are invited to celebrate</p>\r\n  <h1 style=\"font-size:2.8rem; margin:10px 0;\">{{title}}</h1>\r\n  <div style=\"width:60px; height:2px; background:{{accent}}; margin:15px auto;\"></div>\r\n  <p style=\"font-size:1rem; line-height:1.9; color:#555;\">{{message}}</p>\r\n  <div style=\"margin-top:25px; background:{{bg_color}}; padding:15px; border-radius:10px;\">\r\n    <p style=\"color:{{accent}};\">📅 {{event_date}} at {{event_time}}</p>\r\n    <p style=\"color:#666;\">📍 {{venue}}</p>\r\n  </div>\r\n</div>', 1, '2026-06-29 10:16:44'),
(3, 'Fun Birthday', 'birthday', 'bday_fun.jpg', '#fff9c4', '#f57f17', 'Comic Sans MS', '<div class=\"card-wrap\" style=\"background: linear-gradient(135deg, {{bg_color}}, #ffe082); color:#333; padding:50px; text-align:center; border-radius:20px; font-family:{{font}}; border:4px dashed {{accent}};\">\n  <div style=\"font-size:70px;\">🎂🎉🎈</div>\n  <h1 style=\"font-size:2.5rem; color:{{accent}}; text-shadow:2px 2px 4px rgba(0,0,0,0.1);\">Happy Birthday!</h1>\n  <h2 style=\"font-size:1.8rem; color:#e65100; margin:10px 0;\">{{title}}</h2>\n  <p style=\"font-size:1.1rem; line-height:1.8; color:#555; margin:20px 0;\">{{message}}</p>\n  <div style=\"background:{{accent}}; color:#fff; padding:15px; border-radius:12px; margin-top:20px;\">\n    <p>🎊 Join us on {{event_date}}</p>\n    <p>📍 {{venue}}</p>\n  </div>\n</div>', 1, '2026-06-29 10:16:44'),
(4, 'Baby Shower', 'baby_shower', 'baby_shower.jpg', '#e8f5e9', '#2e7d32', 'Trebuchet MS', '<div class=\"card-wrap\" style=\"background: linear-gradient(135deg, {{bg_color}}, #c8e6c9); color:#1b5e20; padding:50px; text-align:center; border-radius:16px; font-family:{{font}};\">\n  <div style=\"font-size:60px;\">🍼👶🌸</div>\n  <h1 style=\"font-size:2.2rem; color:{{accent}};\">{{title}}</h1>\n  <p style=\"font-size:1rem; line-height:1.8; color:#388e3c; margin:20px 0;\">{{message}}</p>\n  <div style=\"border:2px solid {{accent}}; padding:20px; border-radius:12px;\">\n    <p>📅 {{event_date}} | ⏰ {{event_time}}</p>\n    <p>📍 {{venue}}</p>\n  </div>\n</div>', 1, '2026-06-29 10:16:44'),
(5, 'Anniversary Gold', 'anniversary', 'anniv_gold.jpg', '#fff8e1', '#f9a825', 'Times New Roman', '<div class=\"card-wrap\" style=\"background: linear-gradient(135deg, {{bg_color}}, #ffecb3); color:#4e342e; padding:50px; text-align:center; border-radius:16px; font-family:{{font}}; border:2px solid {{accent}};\">\n  <div style=\"font-size:55px;\">💫❤️💫</div>\n  <p style=\"color:{{accent}}; letter-spacing:3px; font-size:0.85rem;\">CELEBRATING</p>\n  <h1 style=\"font-size:2.8rem; color:#bf360c; margin:10px 0;\">{{title}}</h1>\n  <p style=\"font-size:1rem; line-height:1.9; margin:20px 0;\">{{message}}</p>\n  <div style=\"background:{{accent}}; color:#fff; padding:15px; border-radius:10px; margin-top:20px;\">\n    <p>📅 {{event_date}} | 📍 {{venue}}</p>\n  </div>\n</div>', 1, '2026-06-29 10:16:44');

-- --------------------------------------------------------

--
-- Table structure for table `guests`
--

CREATE TABLE `guests` (
  `id` int(11) NOT NULL,
  `card_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `opened_at` timestamp NULL DEFAULT NULL,
  `rsvp_status` enum('pending','accepted','declined') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guests`
--

INSERT INTO `guests` (`id`, `card_id`, `name`, `email`, `phone`, `sent_at`, `opened_at`, `rsvp_status`) VALUES
(1, 1, 'mourine zacharia marwa', 'mourine@gmail.com', '07766554433', NULL, NULL, 'accepted'),
(2, 2, 'mourine zacharia marwa', 'husseinali2334@gmail.com', '07766554433', NULL, NULL, 'pending'),
(3, 3, 'mourine zacharia marwa', 'husseinali2334@gmail.com', '07766554433', '2026-06-29 19:53:12', NULL, 'declined'),
(4, 3, 'ABDALLA ABRAHMANI ABDALLA', 'husseinali2334@gmail.com', '0658216348', '2026-06-29 19:43:13', NULL, 'accepted');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 'Kadi Mpya Inasubiri', 'Mtumiaji ametuma kadi \'karibu katika sherehe ya yangu ya graduations\' kwa idhini.', 1, '2026-06-29 10:24:42'),
(2, 2, 'Kadi Imeidhinishwa! 🎉', 'Kadi yako \'karibu katika sherehe ya yangu ya graduations\' imeidhinishwa. Sasa unaweza kutuma kwa wageni wako.', 0, '2026-06-29 10:28:43'),
(3, 1, 'Kadi Mpya Inasubiri', 'Mtumiaji ametuma kadi \'kadi ya gradiations\' kwa idhini.', 1, '2026-06-29 12:36:38'),
(4, 1, 'Kadi Mpya Inasubiri', 'Mtumiaji ametuma kadi \'karibu katika harusi yangu\' kwa idhini.', 1, '2026-06-29 12:46:14'),
(5, 3, 'Kadi Imeidhinishwa! 🎉', 'Kadi yako \'karibu katika harusi yangu\' imeidhinishwa. Sasa unaweza kutuma kwa wageni wako.', 1, '2026-06-29 17:06:44'),
(6, 3, 'Kadi Imetumwa! 📨', 'Kadi yako \'karibu katika harusi yangu\' imetumwa kwa wageni wako wote kupitia WhatsApp.', 0, '2026-06-29 19:53:12'),
(7, 3, 'Nywila Imebadilishwa 🔐', 'Nywila yako imebadilishwa kikamilifu. Ikiwa hukufanya hivi, tafadhali wasiliana na msimamizi.', 0, '2026-06-29 20:23:25'),
(8, 9, 'Nywila Imebadilishwa 🔐', 'Nywila yako imebadilishwa kikamilifu. Ikiwa hukufanya hivi, tafadhali wasiliana na msimamizi.', 0, '2026-06-29 21:28:21');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_used` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expires_at`, `created_at`, `is_used`) VALUES
(5, 3, 'b65a8f941fa8a1a7912d067c1b4fd61d1beba44866aa533224c65e49cdaee3c74e59fbafe7a94de0c619259a5607a76ad2dc6b1f8e638c22a691f1c6a6783e08', '2026-06-30 01:23:57', '2026-06-29 21:23:57', 0),
(6, 9, 'c701a3b701954ea424877bc0bb672899f2a02d753ff224f2bafca4ffb7471fc71fd82fff4ef1622a335cd0aeb580fc5a0426cba86ec54a737d22d10fd0c15e1e', '2026-06-30 01:27:33', '2026-06-29 21:27:33', 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site_name', 'SmartCard TZ', '2026-06-29 16:35:54'),
(2, 'site_description', 'Mfumo wa Kadi Janja', '2026-06-29 16:35:54'),
(3, 'site_email', 'info@smartcardtz.com', '2026-06-29 16:35:54'),
(4, 'site_phone', '+255 658 216 348', '2026-06-29 16:36:11'),
(5, 'site_address', 'Dar es Salaam, Tanzania', '2026-06-29 16:35:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `otp_code` varchar(10) DEFAULT NULL,
  `otp_expires` bigint(20) DEFAULT NULL,
  `otp` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `profile_photo`, `created_at`, `reset_token`, `reset_expires`, `is_verified`, `otp_code`, `otp_expires`, `otp`) VALUES
(1, 'Mourine Zacharia Marwa', 'mourinezacharia@gmail.com', '+255700000000', '$2a$12$WTSLZR4JCo/czhUPWQlc2eaIxwjD.SJvVtdVAEP4g9v6hho/ffQxe', 'admin', NULL, '2026-06-29 10:16:44', NULL, NULL, 0, NULL, NULL, NULL),
(2, 'ABDALLA ABRAHMANI ABDALLA', 'abdalla@gmail.com', '+255775892103', '$2y$10$ywj5iIkj77LAePCh6Fsdl.L/vvurlS6sGt4CJuyWZaCZt8gsqcdeq', 'user', NULL, '2026-06-29 10:19:17', NULL, NULL, 0, NULL, NULL, NULL),
(3, 'Muhammed Haji Ameir', 'husseinali2334@gmail.com', '0777422920', '$2y$10$QV0ZG5cJp9BmWVc2VepImuEzn5jVkS4uOtgAHSHRAtaszQZyKhxqO', 'user', NULL, '2026-06-29 11:21:05', NULL, NULL, 0, NULL, NULL, NULL),
(9, 'ABDULNASSIR ISSA', 'abdulnasirissa14@gmail.com', '0658216348', '$2y$10$gOKZDkUGemV7yXhTAWQfmu3bR4xWPlK7RAL7EdMAF3mh3opEthoJm', 'user', NULL, '2026-06-29 21:26:11', NULL, NULL, 1, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `template_id` (`template_id`);

--
-- Indexes for table `card_templates`
--
ALTER TABLE `card_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guests`
--
ALTER TABLE `guests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `card_id` (`card_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_user` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cards`
--
ALTER TABLE `cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `card_templates`
--
ALTER TABLE `card_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `guests`
--
ALTER TABLE `guests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cards`
--
ALTER TABLE `cards`
  ADD CONSTRAINT `cards_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cards_ibfk_2` FOREIGN KEY (`template_id`) REFERENCES `card_templates` (`id`);

--
-- Constraints for table `guests`
--
ALTER TABLE `guests`
  ADD CONSTRAINT `guests_ibfk_1` FOREIGN KEY (`card_id`) REFERENCES `cards` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
