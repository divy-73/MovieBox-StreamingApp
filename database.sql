SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL  ,
  `batch` INT NOT NULL  ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES 
('1', '2014_10_12_000000_create_users_table', '1'),
('2', '2014_10_12_100000_create_password_reset_tokens_table', '1'),
('3', '2019_08_19_000000_create_failed_jobs_table', '1'),
('4', '2019_12_14_000001_create_personal_access_tokens_table', '1'),
('5', '2026_04_11_130923_create_movies_table', '1'),
('6', '2026_04_11_130923_create_ratings_table', '1'),
('7', '2026_04_11_130924_add_role_to_users_table', '1'),
('8', '2026_04_11_130924_create_comments_table', '1'),
('9', '2026_04_11_130924_create_watchlists_table', '1');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL  ,
  `email` VARCHAR(255) NOT NULL  ,
  `email_verified_at` datetime NULL  ,
  `password` VARCHAR(255) NOT NULL  ,
  `remember_token` VARCHAR(255) NULL  ,
  `created_at` datetime NULL  ,
  `updated_at` datetime NULL  ,
  `role` VARCHAR(255) NOT NULL DEFAULT 'user' ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES 
('1', 'Admin User', 'admin@moviebox.id', NULL, '$2y$12$NIHw.P19B5viDVtryev1BOX1vg8hNN8OOMa3SNvkARleEFHpKTrdm', NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05', 'admin'),
('2', 'Regular User', 'user@moviebox.id', NULL, '$2y$12$s9T/Ev9HMih7dRAtDAjcweuCdmpgMgf86i7Hjdx7S1PQaRkRGigaK', NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05', 'user'),
('3', 'Earnestine Abbott', 'olaf.hauck@example.org', '2026-04-11 13:13:05', '$2y$12$HXYhs2thU0FrlzAgGMhygeVPPdhty5/23NwcSYIBGa9NfEvvyQm.S', 'IQjbHQhuV8', '2026-04-11 13:13:05', '2026-04-11 13:13:05', 'user'),
('4', 'Prof. Shyann Hirthe PhD', 'tristin95@example.net', '2026-04-11 13:13:05', '$2y$12$HXYhs2thU0FrlzAgGMhygeVPPdhty5/23NwcSYIBGa9NfEvvyQm.S', 'bPpMEzuYHd', '2026-04-11 13:13:05', '2026-04-11 13:13:05', 'user'),
('5', 'Deonte Hickle', 'walker.borer@example.org', '2026-04-11 13:13:05', '$2y$12$HXYhs2thU0FrlzAgGMhygeVPPdhty5/23NwcSYIBGa9NfEvvyQm.S', 'YsyO6NFwxb', '2026-04-11 13:13:05', '2026-04-11 13:13:05', 'user');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL  ,
  `token` VARCHAR(255) NOT NULL  ,
  `created_at` datetime NULL  ,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL  ,
  `connection` TEXT NOT NULL  ,
  `queue` TEXT NOT NULL  ,
  `payload` TEXT NOT NULL  ,
  `exception` TEXT NOT NULL  ,
  `failed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL  ,
  `tokenable_id` BIGINT UNSIGNED NOT NULL  ,
  `name` VARCHAR(255) NOT NULL  ,
  `token` VARCHAR(255) NOT NULL  ,
  `abilities` TEXT NULL  ,
  `last_used_at` datetime NULL  ,
  `expires_at` datetime NULL  ,
  `created_at` datetime NULL  ,
  `updated_at` datetime NULL  ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `movies`;
CREATE TABLE `movies` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL  ,
  `language` VARCHAR(255) NOT NULL  ,
  `type` VARCHAR(255) NOT NULL  ,
  `category` VARCHAR(255) NOT NULL  ,
  `genre` VARCHAR(255) NULL  ,
  `cast` VARCHAR(255) NULL  ,
  `description` TEXT NULL  ,
  `poster_url` VARCHAR(255) NULL  ,
  `video_url` VARCHAR(255) NULL  ,
  `release_date` date NULL  ,
  `created_at` datetime NULL  ,
  `updated_at` datetime NULL  ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `movies` (`id`, `title`, `language`, `type`, `category`, `genre`, `cast`, `description`, `poster_url`, `video_url`, `release_date`, `created_at`, `updated_at`) VALUES 
('1', 'Maatrubhumi', 'Hindi', 'Movie', 'New Uploaded', 'Drama', 'Salman Khan', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('2', 'Bhooth Bangla', 'Hindi', 'Movie', 'Upcoming', 'Comedy Horror', 'Akshay Kumar', NULL, NULL, NULL, '2026-10-31', '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('3', 'The Drama', 'English', 'Movie', 'New Uploaded', 'Drama', 'Robert Pattinson, Zendaya', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('4', 'Super Mario Galaxy Movie', 'English', 'Movie', 'Upcoming', 'Animation', 'Chris Pratt', NULL, NULL, NULL, '2026-12-25', '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('5', 'Mardaani 3', 'Hindi', 'Movie', 'New Uploaded', 'Action', 'Rani Mukerji', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('6', 'Avengers: Doomsday', 'English', 'Movie', 'Upcoming', 'Action', 'Robert Downey Jr.', NULL, NULL, NULL, '2026-05-01', '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('7', 'Toy Story 5', 'English', 'Movie', 'Upcoming', 'Animation', 'Tom Hanks', NULL, NULL, NULL, '2026-06-19', '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('8', 'Inception', 'English', 'Movie', 'Best of All Time', 'Sci-Fi', 'Leonardo DiCaprio', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('9', '3 Idiots', 'Hindi', 'Movie', 'Best of All Time', 'Comedy', 'Aamir Khan', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('10', 'The Dark Knight', 'English', 'Movie', 'Best of All Time', 'Action', 'Christian Bale', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('11', 'Mirzapur Season 4', 'Hindi', 'Web Series', 'Upcoming', 'Crime', 'Pankaj Tripathi', NULL, NULL, NULL, '2026-08-15', '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('12', 'Panchayat Season 5', 'Hindi', 'Web Series', 'Upcoming', 'Comedy', 'Jitendra Kumar', NULL, NULL, NULL, '2026-04-20', '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('13', 'Daredevil: Born Again', 'English', 'Web Series', 'New Uploaded', 'Action', 'Charlie Cox', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('14', 'Gullak Season 5', 'Hindi', 'Web Series', 'New Uploaded', 'Family', 'Jameel Khan', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('15', 'Stranger Things S5', 'English', 'Web Series', 'Upcoming', 'Sci-Fi', 'Millie Bobby Brown', NULL, NULL, NULL, '2026-07-01', '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('16', 'Sacred Games', 'Hindi', 'Web Series', 'Best of All Time', 'Crime', 'Saif Ali Khan', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('17', 'Breaking Bad', 'English', 'Web Series', 'Best of All Time', 'Crime', 'Bryan Cranston', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('18', 'The Boys S4', 'English', 'Web Series', 'New Uploaded', 'Action', 'Karl Urban', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('19', 'Kota Factory', 'Hindi', 'Web Series', 'Best of All Time', 'Drama', 'Jitendra Kumar', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05'),
('20', 'The Crown', 'English', 'Web Series', 'Best of All Time', 'History', 'Claire Foy', NULL, NULL, NULL, NULL, '2026-04-11 13:13:05', '2026-04-11 13:13:05');

DROP TABLE IF EXISTS `ratings`;
CREATE TABLE `ratings` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL  ,
  `movie_id` BIGINT UNSIGNED NOT NULL  ,
  `rating` INT NOT NULL  ,
  `created_at` datetime NULL  ,
  `updated_at` datetime NULL  ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL  ,
  `movie_id` BIGINT UNSIGNED NOT NULL  ,
  `content` TEXT NOT NULL  ,
  `created_at` datetime NULL  ,
  `updated_at` datetime NULL  ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `watchlists`;
CREATE TABLE `watchlists` (
  `id` BIGINT UNSIGNED NOT NULL  AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL  ,
  `movie_id` BIGINT UNSIGNED NOT NULL  ,
  `created_at` datetime NULL  ,
  `updated_at` datetime NULL  ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
