-- Challenge 1b: clean MySQL initialization, not a production data dump.
-- Import into an EMPTY database selected by your MySQL client.
-- Four required demonstration accounts; all contact details are fictitious.
-- Runtime secrets, sessions, uploaded filenames and challenge answers are excluded.
SET NAMES utf8mb4;
SET time_zone = '+07:00';

CREATE TABLE `b1_users` (
 `id` bigint unsigned NOT NULL AUTO_INCREMENT,
 `username` varchar(50) NOT NULL,
 `name` varchar(120) NOT NULL,
 `email` varchar(255) NOT NULL,
 `phone` varchar(20) NOT NULL,
 `password` varchar(255) NOT NULL,
 `role` enum('teacher','student') NOT NULL DEFAULT 'student',
 `remember_token` varchar(100) DEFAULT NULL,
 `created_at` timestamp NULL DEFAULT NULL,
 `updated_at` timestamp NULL DEFAULT NULL,
 PRIMARY KEY (`id`), UNIQUE KEY `b1_users_username_unique` (`username`), UNIQUE KEY `b1_users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `b1_sessions` (
 `id` varchar(255) NOT NULL,
 `user_id` bigint unsigned DEFAULT NULL,
 `ip_address` varchar(45) DEFAULT NULL,
 `user_agent` text,
 `payload` longtext NOT NULL,
 `last_activity` int NOT NULL,
 PRIMARY KEY (`id`), KEY `b1_sessions_user_id_index` (`user_id`), KEY `b1_sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `b1_messages` (
 `id` bigint unsigned NOT NULL AUTO_INCREMENT,
 `sender_id` bigint unsigned NOT NULL,
 `recipient_id` bigint unsigned NOT NULL,
 `body` text NOT NULL,
 `created_at` timestamp NULL DEFAULT NULL,
 `updated_at` timestamp NULL DEFAULT NULL,
 PRIMARY KEY (`id`), KEY `b1_messages_recipient_id_created_at_index` (`recipient_id`,`created_at`),
 CONSTRAINT `b1_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `b1_users` (`id`) ON DELETE CASCADE,
 CONSTRAINT `b1_messages_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `b1_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `b1_assignments` (
 `id` bigint unsigned NOT NULL AUTO_INCREMENT,
 `title` varchar(160) NOT NULL,
 `description` text,
 `file_path` varchar(255) NOT NULL,
 `original_name` varchar(255) NOT NULL,
 `size` bigint unsigned NOT NULL,
 `created_by` bigint unsigned NOT NULL,
 `created_at` timestamp NULL DEFAULT NULL,
 `updated_at` timestamp NULL DEFAULT NULL,
 PRIMARY KEY (`id`),
 CONSTRAINT `b1_assignments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `b1_users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `b1_submissions` (
 `id` bigint unsigned NOT NULL AUTO_INCREMENT,
 `assignment_id` bigint unsigned NOT NULL,
 `student_id` bigint unsigned NOT NULL,
 `file_path` varchar(255) NOT NULL,
 `original_name` varchar(255) NOT NULL,
 `size` bigint unsigned NOT NULL,
 `created_at` timestamp NULL DEFAULT NULL,
 `updated_at` timestamp NULL DEFAULT NULL,
 PRIMARY KEY (`id`), UNIQUE KEY `b1_submissions_assignment_id_student_id_unique` (`assignment_id`,`student_id`),
 CONSTRAINT `b1_submissions_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `b1_assignments` (`id`) ON DELETE CASCADE,
 CONSTRAINT `b1_submissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `b1_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `b1_challenges` (
 `id` bigint unsigned NOT NULL AUTO_INCREMENT,
 `title` varchar(160) NOT NULL,
 `hint` text NOT NULL,
 `directory` varchar(32) NOT NULL,
 `created_by` bigint unsigned NOT NULL,
 `created_at` timestamp NULL DEFAULT NULL,
 `updated_at` timestamp NULL DEFAULT NULL,
 PRIMARY KEY (`id`), UNIQUE KEY `b1_challenges_directory_unique` (`directory`),
 CONSTRAINT `b1_challenges_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `b1_users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `b1_migrations` (
 `id` int unsigned NOT NULL AUTO_INCREMENT,
 `migration` varchar(255) NOT NULL,
 `batch` int NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `b1_migrations` (`migration`,`batch`) VALUES ('2026_12_29_000001_create_classroom_tables',1);
INSERT INTO `b1_users` (`id`,`username`,`name`,`email`,`phone`,`password`,`role`,`remember_token`,`created_at`,`updated_at`) VALUES ('1','teacher1','Nguyễn Minh Anh','teacher1@classroom.example','0901000001','$2y$12$1Il0VTi.Wvb5Kt0bkZ1/V.ztA6nX2mFfHPAgdCDhV/vM5NybU182W','teacher',NULL,'2026-12-29 12:04:05','2026-12-29 12:04:05');
INSERT INTO `b1_users` (`id`,`username`,`name`,`email`,`phone`,`password`,`role`,`remember_token`,`created_at`,`updated_at`) VALUES ('2','teacher2','Trần Hoàng Nam','teacher2@classroom.example','0901000002','$2y$12$EOSYzxcG2q9FYvwhEm6DoODn0MRF/nyORDWReokpHqZMW//xb27gK','teacher',NULL,'2026-12-29 12:04:05','2026-12-29 12:04:05');
INSERT INTO `b1_users` (`id`,`username`,`name`,`email`,`phone`,`password`,`role`,`remember_token`,`created_at`,`updated_at`) VALUES ('3','student1','Lê Gia Hân','student1@classroom.example','0902000001','$2y$12$.JtccG.gt//xEnh65yJ9b.VpvtGtj.N5hcxfhrCJMllonT7bRLVPW','student',NULL,'2026-12-29 12:04:06','2026-12-29 12:04:06');
INSERT INTO `b1_users` (`id`,`username`,`name`,`email`,`phone`,`password`,`role`,`remember_token`,`created_at`,`updated_at`) VALUES ('4','student2','Phạm Đức Huy','student2@classroom.example','0902000002','$2y$12$NJH1fsdqElBapr8UIJRxyOyRemGne4/kXUBvO9250ApwsWpYnteh2','student',NULL,'2026-12-29 12:04:06','2026-12-29 12:04:06');
