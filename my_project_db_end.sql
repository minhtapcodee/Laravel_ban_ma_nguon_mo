-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2025 at 03:58 PM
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
-- Database: `my_project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank`
--

CREATE TABLE `bank` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `account_name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `note` varchar(255) NOT NULL,
  `status` enum('active','lock') NOT NULL DEFAULT 'active',
  `payos_config` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank`
--

INSERT INTO `bank` (`id`, `name`, `code`, `account_number`, `account_name`, `address`, `note`, `status`, `payos_config`, `created_at`, `updated_at`) VALUES
(5, 'MB bank', 'mb', '07665666131812', 'HUYNH VIET ANH MINH', 'Bắc Từ Liêm', 'hi', 'active', NULL, '2025-09-16 20:23:17', '2025-09-16 20:23:17'),
(10, 'BIDV BANK', 'bidv', '22111061136', 'NGUYEN THI THUY LINH', 'CAU GIAY', 'hehehhe', 'active', NULL, '2025-09-21 23:42:45', '2025-09-24 18:37:59'),
(11, 'MB BANK', 'vcb', '1888814102004', 'NGUYEN THI THUY LINH', 'CAU GIAY', 'hehehhe', 'active', NULL, '2025-09-24 22:39:19', '2025-09-24 22:39:19');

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
-- Table structure for table `keyword`
--

CREATE TABLE `keyword` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `keyword` varchar(255) NOT NULL,
  `search_count` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keyword`
--

INSERT INTO `keyword` (`id`, `keyword`, `search_count`, `created_at`, `updated_at`) VALUES
(1, 'source', 3, '2025-08-17 18:35:16', '2025-08-17 23:26:22'),
(2, 'tung', 1, '2025-08-17 23:26:33', '2025-08-17 23:26:33'),
(3, 'huhu', 1, '2025-08-17 23:35:30', '2025-08-17 23:35:30'),
(4, 'thùy linh cute', 1, '2025-08-19 00:16:13', '2025-08-19 00:16:13'),
(5, 'code', 6, '2025-08-21 00:21:04', '2025-10-07 02:28:40'),
(6, 'php', 3, '2025-08-21 00:30:49', '2025-08-21 01:09:07');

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
(4, '2024_06_29_110701_create_personal_access_tokens_table', 1),
(5, '2025_02_06_124052_bank', 1),
(6, '2025_02_07_051710_withdraw', 1),
(7, '2025_02_07_061900_ticket', 1),
(8, '2025_02_07_094356_post', 1),
(9, '2025_02_07_120737_voucher', 1),
(10, '2025_02_08_073350_product', 1),
(11, '2025_02_10_071204_setting', 1),
(12, '2025_02_15_050318_report', 1),
(13, '2025_02_17_115941_create_keyword_table', 1),
(14, '2025_02_20_095747_orders', 1),
(15, '2025_02_21_085915_notify', 1),
(16, '2025_09_11_040022_add_google_columns_to_users_table', 2),
(17, '2025_09_19_035849_create_transactions_table', 3),
(18, '2025_09_22_021751_create_transactions_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `notify`
--

CREATE TABLE `notify` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notify`
--

INSERT INTO `notify` (`id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 'Im here', 'hihiiii', '2025-08-24 23:12:26', '2025-08-24 23:12:26'),
(2, 'hahaha', 'gảim giá vovher', '2025-09-07 20:38:51', '2025-09-07 20:38:51'),
(3, 'gvbhjnkm', 'nm', '2025-09-10 23:08:00', '2025-09-10 23:08:00'),
(4, 'jb', 'dfghj', '2025-09-24 01:50:57', '2025-09-24 01:50:57');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `id_store` int(11) NOT NULL,
  `download_path` varchar(255) NOT NULL,
  `original_price` int(11) NOT NULL,
  `discount_price` int(11) NOT NULL DEFAULT 0,
  `discount` int(11) NOT NULL DEFAULT 0,
  `final_price` int(11) NOT NULL,
  `is_reviewed` tinyint(1) NOT NULL DEFAULT 0,
  `rating` tinyint(4) DEFAULT NULL,
  `review_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `product_id`, `id_store`, `download_path`, `original_price`, `discount_price`, `discount`, `final_price`, `is_reviewed`, `rating`, `review_note`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 2, 'https://api.imgur.com/3/image', 20000, 0, 0, 0, 1, 3, 'anhminh', '2025-08-17 10:21:40', '2025-08-17 10:22:18'),
(2, 3, 3, 4, 'https://chatgpt.com/c/68a2845a-1a68-8328-ae81-a8094dd87f3d', 500000, 50000, 10, 450000, 1, 3, 'phim rất hay , cần học hỏi thêm', '2025-08-18 23:09:35', '2025-08-18 23:10:19'),
(3, 3, 2, 4, 'https://cloudinary.com/documentation/php_quickstart', 400000, 40000, 10, 360000, 1, 2, NULL, '2025-08-18 23:10:45', '2025-08-18 23:10:55'),
(4, 3, 4, 2, 'https://web.facebook.com/anh.minh.179311', 200000, 100000, 50, 100000, 1, 5, NULL, '2025-08-21 04:24:11', '2025-08-21 04:25:33'),
(5, 2, 6, 3, 'https://grok.com/chat/83b5a582-aa2c-4ffc-81fd-da892e93d2b1', 10000, 5000, 50, 5000, 0, NULL, NULL, '2025-08-22 19:51:33', '2025-08-22 19:51:33'),
(6, 2, 5, 3, 'https://web.facebook.com/anh.minh.179311', 200000, 0, 0, 0, 1, 4, 'uiih', '2025-08-24 23:08:07', '2025-08-24 23:08:24'),
(7, 4, 1, 2, 'https://api.imgur.com/3/image', 20000, 10000, 50, 10000, 1, 4, 'khổnvfdfffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffff', '2025-08-24 23:23:19', '2025-08-24 23:23:37'),
(8, 4, 5, 3, 'https://web.facebook.com/anh.minh.179311', 200000, 0, 0, 0, 0, NULL, NULL, '2025-08-24 23:46:15', '2025-08-24 23:46:15'),
(9, 6, 1, 2, 'https://api.imgur.com/3/image', 20000, 0, 0, 0, 1, 4, 'xuất khẩu', '2025-08-25 01:45:50', '2025-08-25 01:46:07'),
(10, 7, 1, 2, 'https://api.imgur.com/3/image', 20000, 0, 0, 0, 1, 5, 'nhanh', '2025-08-25 01:51:56', '2025-08-25 01:52:06'),
(11, 8, 1, 2, 'https://api.imgur.com/3/image', 20000, 0, 0, 0, 1, 5, 'haizz', '2025-08-25 01:54:59', '2025-08-25 01:55:10'),
(12, 9, 1, 2, 'https://api.imgur.com/3/image', 20000, 0, 0, 0, 1, 2, 'dfghjk', '2025-08-25 01:57:20', '2025-08-25 01:57:35'),
(13, 9, 6, 3, 'https://grok.com/chat/83b5a582-aa2c-4ffc-81fd-da892e93d2b1', 10000, 5000, 50, 5000, 0, NULL, NULL, '2025-08-25 02:00:16', '2025-08-25 02:00:16'),
(14, 2, 2, 4, 'https://cloudinary.com/documentation/php_quickstart', 400000, 200000, 50, 200000, 1, 3, 'nnn', '2025-09-07 20:06:52', '2025-09-07 20:07:11'),
(15, 2, 3, 4, 'https://chatgpt.com/c/68a2845a-1a68-8328-ae81-a8094dd87f3d', 500000, 250000, 50, 250000, 0, NULL, NULL, '2025-09-09 23:45:19', '2025-09-09 23:45:19'),
(16, 3, 10, 2, 'https://www.studocu.vn/vn/document/truong-cao-dang-thuc-hanh-fpt/du-an-1-fpt/pk02909/88522305', 50000, 0, 0, 0, 0, NULL, NULL, '2025-09-10 23:44:50', '2025-09-10 23:44:50'),
(17, 15, 10, 2, 'https://www.studocu.vn/vn/document/truong-cao-dang-thuc-hanh-fpt/du-an-1-fpt/pk02909/88522305', 50000, 0, 0, 0, 0, NULL, NULL, '2025-09-13 00:46:45', '2025-09-13 00:46:45'),
(18, 3, 18, 2, 'https://www.youtube.com/watch?v=Z3QNEHGDJDo&list=RDZ3QNEHGDJDo&start_radio=1', 350000, 0, 0, 0, 0, NULL, NULL, '2025-10-04 13:39:22', '2025-10-04 13:39:22'),
(19, 3, 7, 2, 'https://www.mulgati.com/pages/he-thong-cua-hang-1', 20000, 0, 0, 0, 0, NULL, NULL, '2025-10-04 22:59:08', '2025-10-04 22:59:08'),
(20, 3, 11, 2, 'https://github.com/minhtapcodee/webSourceCode', 200000, 0, 0, 0, 0, NULL, NULL, '2025-10-04 23:17:41', '2025-10-04 23:17:41'),
(21, 4, 11, 2, 'https://github.com/minhtapcodee/webSourceCode', 200000, 0, 0, 0, 0, NULL, NULL, '2025-10-05 03:29:31', '2025-10-05 03:29:31'),
(22, 4, 7, 2, 'https://www.mulgati.com/pages/he-thong-cua-hang-1', 20000, 0, 0, 0, 0, NULL, NULL, '2025-10-05 03:33:08', '2025-10-05 03:33:08'),
(23, 4, 9, 2, 'https://play.google.com/store/apps/details?id=com.islandgames.disea', 40300, 0, 0, 0, 0, NULL, NULL, '2025-10-05 04:03:25', '2025-10-05 04:03:25'),
(24, 4, 6, 3, 'https://grok.com/chat/83b5a582-aa2c-4ffc-81fd-da892e93d2b1', 10000, 0, 0, 0, 0, NULL, NULL, '2025-10-05 04:04:56', '2025-10-05 04:04:56'),
(25, 4, 4, 2, 'https://web.facebook.com/anh.minh.179311', 200000, 0, 0, 0, 0, NULL, NULL, '2025-10-05 04:53:58', '2025-10-05 04:53:58');

--
-- Triggers `orders`
--
DELIMITER $$
CREATE TRIGGER `after_order_insert` AFTER INSERT ON `orders` FOR EACH ROW BEGIN
    DECLARE total_price INT;

    SET total_price = NEW.final_price;

    IF total_price = 0 THEN
        SET total_price = NEW.original_price;
    END IF;

    UPDATE users
    SET balance = balance - total_price
    WHERE id = NEW.user_id;

    UPDATE users
    SET balance = balance + total_price,
        income = income + total_price
    WHERE id = NEW.id_store;
END
$$
DELIMITER ;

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
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`id`, `title`, `thumbnail`, `content`, `created_at`, `updated_at`) VALUES
(5, 'Im here', 'thumbnails/VOg7pTWd6ahQ7cVmAPg2nNzcdrX1THnZyh3Us72t.jpg', 'ghhju', '2025-08-27 20:28:11', '2025-08-27 20:28:11'),
(6, 'code hunre', 'thumbnails/6CN9AK1fZPC5Xic7Fvy6RJWH2zAbRtaYi19JYOHy.png', 'mệt mỏi ghê á', '2025-08-27 20:44:25', '2025-08-27 20:44:25'),
(7, 'hà tĩnh cố lên', 'thumbnails/N7B9wbQSqbmpDKloy5sschiJn9lQzWs0hRFKnNqf.jpg', 'hnhh', '2025-08-27 21:04:33', '2025-08-27 21:04:33'),
(8, 'hà tĩnh cố lên111', 'thumbnails/JBq7dWNxSx8lcoaSJc36ahsYotByi4cj0pvvv8N3.jpg', 'nnnnnnnnn', '2025-08-27 21:13:59', '2025-08-27 21:13:59'),
(9, 'khó nói', 'thumbnails/IU7GnL34Gqufgvab8fLtpKUX5y3iJvJybIOMBibU.jpg', '<p>hay ghê </p>', '2025-08-27 21:21:24', '2025-08-27 21:21:24'),
(10, 'hohooooo', 'thumbnails/RJlEUO4iDxDAb1oIdcCAzpJPtrx069NR9psLJWpV.jpg', '<p> bbbbb</p>', '2025-08-28 18:20:36', '2025-08-28 18:20:36'),
(11, 'view', 'thumbnails/8ZPtT3D60W3eFjxSow5Uk7rrO6jpKFwpZj3bcOCi.jpg', '<p>g  hc</p>', '2025-08-28 18:21:23', '2025-08-28 18:21:23'),
(12, 'Thị trường website hiện tại rất năng động và cạnh tranh, với nhu cầu thiết kế chuyên nghiệp, tối ưu hóa tốc độ trang, và trải nghiệm người dùng tốt để thu hút khách hàng và mở rộng tệp khách hàng tiềm năng.', 'thumbnails/suFy0hIzux0dXUZCTlvp6mNFQBwfc9F7Qwbxcv4Y.jpg', '<p>Các đặc điểm chính của thị trường website hiện tại:&nbsp;</p><ul><li><strong>Nhu cầu cao:</strong></li><li>Ngày càng nhiều doanh nghiệp nhận ra tầm quan trọng của website để xây dựng hình ảnh chuyên nghiệp, tiếp cận khách hàng mới, và tối ưu hóa chi phí quảng cáo.</li><li><strong>Cạnh tranh gay gắt:</strong></li><li>Có nhiều đơn vị thiết kế website cung cấp dịch vụ, dẫn đến sự cạnh tranh về chất lượng, giá cả, và các giải pháp sáng tạo.</li><li><strong>Xu hướng thiết kế hiện đại:</strong></li><li class=\"ql-indent-1\"><strong>Tối giản và bất đối xứng:</strong>&nbsp;Các thiết kế tối giản, cùng với bố cục bất đối xứng, giúp trang web trở nên hấp dẫn và thu hút khách hàng hơn.</li><li class=\"ql-indent-1\"><strong>Tối ưu hóa tốc độ trang:</strong>&nbsp;Tốc độ tải trang nhanh là yếu tố quan trọng giúp tăng trải nghiệm người dùng và cải thiện thứ hạng trên các công cụ tìm kiếm (SEO).</li><li class=\"ql-indent-1\"><strong>Trải nghiệm người dùng (UX):</strong>&nbsp;Thiết kế website không chỉ đẹp mà còn phải dễ sử dụng, mang lại trải nghiệm tốt cho người dùng khi truy cập.</li><li><strong>Tầm quan trọng của SEO:</strong></li><li>Việc tối ưu hóa công cụ tìm kiếm (SEO) giúp website có thứ hạng cao hơn, tăng khả năng hiển thị và tiếp cận với khách hàng tiềm năng.</li><li><strong>Mở rộng kênh bán hàng:</strong></li><li>Website đóng vai trò là một kênh quan trọng giúp doanh nghiệp mở rộng thị trường và tăng doanh thu thông qua việc bán hàng trực tuyến và tiếp cận nhiều đối tượng khách hàng hơn.</li></ul><p><br></p>', '2025-09-06 21:35:10', '2025-09-06 21:35:10'),
(13, 'Top 12 loại ngôn ngữ lập trình phổ biến nhất hiện nay', 'thumbnails/gIHC2H5WtzUXCkY2b1DU1Uf2yqfhTzjTADElNPQw.jpg', '<h2><strong>Những điểm chính</strong></h2><ul><li>Định nghĩa:&nbsp;Hiểu được ngôn ngữ lập trình là gì, mục đích và ứng dụng trong việc điều khiển máy tính và phát triển phần mềm.</li><li>Lịch sử phát triển:&nbsp;Nắm được quá trình hình thành và phát triển của các ngôn ngữ lập trình từ thời kỳ sơ khai đến hiện đại.</li><li>Ứng dụng và vai trò:&nbsp;Nhận thức được tầm quan trọng của ngôn ngữ lập trình trong khoa học, công nghệ và đời sống con người.</li><li>Cấu trúc và thành phần:&nbsp;Nắm vững các thành phần cốt lõi của một ngôn ngữ lập trình, bao gồm tập hợp ký tự, cú pháp và ngữ nghĩa.</li><li>Phân loại:&nbsp;Phân biệt các loại ngôn ngữ lập trình theo mức độ trừu tượng và phương pháp xây dựng.</li><li>Các yếu tố cơ bản cấu thành:&nbsp;Hiểu rõ các yếu tố cơ bản như cấu trúc dữ liệu, tên biến, câu lệnh điều kiện và tái sử dụng mã nguồn.</li><li>Top 12 ngôn ngữ lập trình phổ biến:&nbsp;Khám phá các ngôn ngữ lập trình web phổ biến, đặc điểm, ứng dụng và mức lương trung bình của mỗi ngôn ngữ.</li><li>Nên học Ngôn ngữ lập trình nào:&nbsp;Tìm được định hướng lựa chọn ngôn ngữ lập trình phù hợp với mục tiêu và nhu cầu cá nhân.</li><li>Giới thiệu về VPS Vietnix:&nbsp;Khám phá giải pháp máy chủ ảo VPS mạnh mẽ, tốc độ cao và ổn định của Vietnix, hỗ trợ học tập và triển khai ứng dụng hiệu quả.</li><li>Câu hỏi thường gặp:&nbsp;Tìm câu trả lời nhanh cho các thắc mắc cơ bản về các loại ngôn ngữ lập trình.</li></ul><p><br></p>', '2025-09-06 21:38:23', '2025-09-06 21:38:23'),
(14, 'Thị trường ngành game bùng nổ', 'thumbnails/SPqypLaAtxnvCAdbJtZhVtD7m89FIKpFxEuOA1ga.jpg', '<h3><strong>Tiềm năng phát triển</strong></h3><p><strong><em>Thị trường game bùng nổ</em></strong></p><p>Việt Nam hiện là một trong những thị trường game phát triển nhanh nhất trong khu vực Đông Nam Á. Theo báo cáo của Newzoo, doanh thu từ game tại Việt Nam đạt hơn 500 triệu USD vào năm 2023, với số lượng người chơi lên đến hàng chục triệu. Thị trường game mobile chiếm phần lớn trong doanh thu này, nhờ vào sự phổ biến của điện thoại thông minh và kết nối internet tốc độ cao.</p><p><strong><em>Sự hỗ trợ từ chính phủ và các tổ chức</em></strong></p><p>Chính phủ Việt Nam nhận thấy tầm quan trọng của ngành công nghiệp game và đã đưa ra nhiều chính sách hỗ trợ phát triển. Các chương trình khuyến khích nghiên cứu và phát triển (R&amp;D), miễn giảm thuế cho các công ty công nghệ cao, và các quỹ đầu tư hỗ trợ khởi nghiệp là những động thái tích cực. Ngoài ra, các tổ chức lớn như VNG, Gameloft, Glass Egg đã và đang đầu tư mạnh mẽ vào việc đào tạo và phát triển nhân tài trong lĩnh vực này.</p><p><strong><em>Cơ hội khởi nghiệp</em></strong></p><p>Ngành lập trình game mang đến nhiều cơ hội khởi nghiệp cho giới trẻ Việt Nam. Các công ty khởi nghiệp như Sky Mavis, nhà phát triển trò chơi nổi tiếng Axie Infinity, đã khẳng định vị thế trên thị trường quốc tế, tạo động lực và niềm tin cho các nhà phát triển trẻ theo đuổi đam mê. Nhiều startup game khác cũng đang nổi lên, tạo ra môi trường kinh doanh sôi động và cạnh tranh.</p><h3><strong>Thách thức đối mặt</strong></h3><p><strong><em>Thiếu hụt nguồn nhân lực chất lượng cao</em></strong></p><p>Mặc dù có tiềm năng lớn, ngành lập trình game tại Việt Nam vẫn đối mặt với tình trạng thiếu hụt nguồn nhân lực chất lượng cao. Nhiều sinh viên CNTT chưa được đào tạo chuyên sâu về lập trình game, thiếu kỹ năng thực tiễn và kinh nghiệm làm việc thực tế. Chương trình giảng dạy tại nhiều trường còn thiếu tính cập nhật, chưa đáp ứng được yêu cầu khắt khe của ngành.</p><p><strong><em>Cạnh tranh khốc liệt</em></strong></p><p>Thị trường game không chỉ hấp dẫn các nhà phát triển trong nước mà còn thu hút nhiều công ty game quốc tế. Sự hiện diện của các hãng game lớn từ nước ngoài đặt ra áp lực cạnh tranh rất lớn cho các nhà phát triển Việt Nam. Để có thể cạnh tranh, các nhà phát triển trong nước phải không ngừng sáng tạo và nâng cao chất lượng sản phẩm, điều này đòi hỏi sự đầu tư lớn về thời gian và nguồn lực.</p>', '2025-09-06 21:40:48', '2025-09-06 21:40:48'),
(15, 'các mẫu trang web hot nhất hiện nay', 'thumbnails/eLuRt6SKkE3pdHkm6epkEzVZa7c3DsFDKV6kwOdB.jpg', '<p>Trong thời đại kỹ thuật số ngày nay, các trang web quan trọng hơn bao giờ hết. Chúng là ấn tượng đầu tiên mà nhiều người có về một doanh nghiệp và chúng có thể tạo ra hoặc phá vỡ một giao dịch bán hàng. Đó là lý do tại sao việc có nhiều hơn một trang web đẹp lại quan trọng đến vậy. Nó phải được thiết kế tốt, hướng đến khách truy cập của bạn. Các trang web đẹp dễ sử dụng, dễ truy cập và hấp dẫn về mặt thị giác với màu sắc, phông chữ và hình ảnh kết hợp với nhau để tạo ra trải nghiệm dễ chịu.</p><p class=\"ql-align-center\"><br></p><p>Ở đầu trang web phi lợi nhuận này của Vườn thú Nashville là một menu điều hướng dễ sử dụng với danh sách liên kết được sắp xếp hợp lý đến các trang nội bộ khác. Khi bạn di chuột qua bất kỳ mục nào, một menu phụ điều hướng thả xuống sẽ xuất hiện với nhiều tùy chọn hơn. Ngoài ra, thiết kế phản hồi sử dụng màu sắc và lời kêu gọi hành động (CTA) rõ ràng, giúp cải thiện trải nghiệm của người dùng và đảm bảo rằng khách truy cập có thể tìm thấy những gì họ cần một cách nhanh chóng. </p><p><strong>Điểm tốt:</strong>&nbsp;Hình ảnh hấp dẫn.</p><p class=\"ql-align-justify\">Mọi người thích xem các trang web được thiết kế đẹp mắt, thu hút sự chú ý của họ. Và nếu chúng ta biết bất cứ điều gì từ những người đang&nbsp;tìm kiếm đồng hồ xa xỉ&nbsp;, thì hình ảnh mạnh mẽ và chi tiết là quan trọng. Trang web này cho thấy cách tiếp cận không khoan nhượng của thương hiệu đối với nghề thủ công với hình ảnh, video và đồ họa chất lượng cao, khiến nó trở thành một trong những trang web hấp dẫn nhất. Nó thu hút sự chú ý của khách truy cập và truyền tải thông tin hiệu quả trong khi mang lại trải nghiệm hấp dẫn về mặt thị giác.</p><p>&nbsp;Mỗi giây đều có giá trị khi nói đến tốc độ tải trang. Nếu một trang mất hơn ba giây để tải, tỷ lệ thoát tăng 32% — và tăng 90% nếu trang mất năm giây trở lên để tải. UBC là một trường đại học hàng đầu của Canada tọa lạc tại Vancouver và sử dụng thiết kế trang web đơn giản và sạch sẽ. Để giữ chân người dùng, họ sử dụng hình ảnh và video nén để tăng thời gian tải cho trang web của mình, đặc biệt là trên thiết bị di động.</p>', '2025-09-06 21:44:40', '2025-09-06 21:44:40');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `UserID` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `extra_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_images`)),
  `category` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `demo` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `commitment` text DEFAULT NULL,
  `detailed_description` text DEFAULT NULL,
  `installation_guide` text DEFAULT NULL,
  `downloads` int(11) NOT NULL DEFAULT 0,
  `views` int(11) NOT NULL DEFAULT 0,
  `rating_count` int(11) NOT NULL DEFAULT 0,
  `reviews` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`reviews`)),
  `status` enum('active','pending','cancel') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `UserID`, `title`, `cover_image`, `extra_images`, `category`, `type`, `demo`, `link`, `price`, `short_description`, `commitment`, `detailed_description`, `installation_guide`, `downloads`, `views`, `rating_count`, `reviews`, `status`, `created_at`, `updated_at`) VALUES
(1, '2', 'Source code AI Ứng Dụng Trí Tuệ Nhân Tạo Nhận Diện Hoa Quả Với Python', '/assets/img/users.png', NULL, '2', '1', 'https://api.imgur.com/3/image', 'https://api.imgur.com/3/image', 20000, 'hihi', 'iu', 'hiii', NULL, 6, 53, 6, '4.1', 'active', '2025-08-11 17:05:40', '2025-10-05 04:04:39'),
(2, '4', 'tung tung tung sahua', '/assets/img/shahua.jpg\n', NULL, '0', '1', 'https://console.cloudinary.com/app/c-785d72e1ce8415a8a2485390a08bad/image/getting-started', 'https://cloudinary.com/documentation/php_quickstart', 0, 'Chán chả muốn nói', 'Đảm bảo uy tín', 'hẹ hẹ ', 'installation_guide', 5, 129, 2, '3.8', 'active', '2025-08-18 06:15:18', '2025-09-10 00:38:10'),
(3, '4', 'Thanh gươm diệt quỷ', '/assets/img/tandiro.jpg', '\"/assets/img/zenisu.jpg\"', '4', '3', 'https://imgur.com/signin#%2F', 'https://chatgpt.com/c/68a2845a-1a68-8328-ae81-a8094dd87f3d', 500000, 'Bộ phim được chuyển thể dựa trên phân đoạn \"Lâu đài vô cực\" từ bộ manga Thanh gươm diệt quỷ của Gotōge Koyoharu. Đây là tác phẩm thứ tư đồng thời là phần tiếp nối nội dung của mùa 4 trong loạt phim điện ảnh chuyển thể từ bộ anime truyền hình cùng tên. Khác biệt với hai phần phim tổng hợp Đường đến làng rèn gươm và Đại trụ đặc huấn, phần Vô hạn thành được sản xuất dưới dạng phim điện ảnh độc lập có thời lượng đầy đủ, tương tự với Chuyến tàu vô tận, nhằm đáp ứng quy mô nội dung đồ sộ và cường độ kịch tính theo nguyên tác bộ truyện.', 'uy tín không hề lừa ', 'ra rạp phim mà mua nhé', 'hỏi chat gpt', 2002, 2146, 1, '4', 'active', '2025-10-01 06:36:50', '2025-10-07 02:29:33'),
(4, '2', 'code hunre', 'http://localhost:8000/storage/uploads/2025/09/07/27n7k4Z5qZEEUbcKM8w4de8vVmd0m4Fv5arak3xQ.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/NKWjCnwcMaqfTrdFiSyVQ9OShDN6H5sGI1sWQouA.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/aqTGMHjZZbvIQh50JEi5Z2GhQ7ZEgKZcjPwl4HPT.jpg\"]', '0', '0', 'https://web.facebook.com/anh.minh.179311', 'https://web.facebook.com/anh.minh.179311', 200000, 'code của minh code dạo', 'uy tín chất lượng cao', '<p>hihi hhaha</p>', '<p>hỏi a minh nhé&nbsp;</p>', 2, 8, 1, '4', 'active', '2025-08-21 00:20:16', '2025-10-05 04:53:58'),
(5, '3', 'Im here', 'http://localhost:8000/storage/uploads/2025/08/21/aDlJ8kfs8gvbzLKVBQKhtanKcZyGXBXENeUlMC8R.png', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/08\\/21\\/87gOUtYhPg0heX21brLS2flKTCGxBUnNT9RCi27V.jpg\"]', '0', '1', 'https://web.facebook.com/anh.minh.179311', 'https://web.facebook.com/anh.minh.179311', 200000, 'code của minh code dạo', 'klll', '<p>bbbb</p>', '<p>bbbb</p>', 2, 21, 1, '4', 'active', '2025-08-21 01:32:53', '2025-10-05 03:23:53'),
(6, '3', 'thư viện', 'http://localhost:8000/storage/uploads/2025/08/23/wQImYcNtlPi3LQm2qeKVhB3ovLuA4wbfO9s6MssZ.jpg', '[]', '10', '1', 'https://grok.com/chat/83b5a582-aa2c-4ffc-81fd-da892e93d2b1', 'https://grok.com/chat/83b5a582-aa2c-4ffc-81fd-da892e93d2b1', 10000, 'hihi', 'hii', '<p>hiihi</p>', '<p>ihihii</p>', 3, 17, 0, NULL, 'active', '2025-08-22 19:49:11', '2025-10-05 04:04:56'),
(7, '2', 'Hệ thống quản lý cửa bàng bán giày quần áo phụ kiện PHP-MySQL', 'http://localhost:8000/storage/uploads/2025/09/03/vqT2hjJg0WLMnCpyKGLDYVCp0gaOnRIOnvWXYCix.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/03\\/o7laHDcZr495VMrNMeBd0fH3av1iY18cNcKHJ7uZ.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/03\\/VTCTQdg2pvzfeUShHasRneOWHaEK2jTCrYxW731Y.jpg\"]', '0', '1', 'https://www.mulgati.com/', 'https://www.mulgati.com/pages/he-thong-cua-hang-1', 20000, 'Giao diện quản trị trực quan dễ dàng tùy chỉnh', 'Nếu cần hỗ trợ vui lòng liên hệ  với  mình, thông tin  liên hệ sẽ  hiển thị  sau khi mua thành công. Cảm ơn', '<p>Tài khoản admin</p><p>admin@gmail.com</p><p>admin123456</p><p>Khách hàng&nbsp;</p><p>nva@gmail.com</p><p>Admin@123456</p>', '<p>Cài đặt xampp hoặc laragon</p><p>&nbsp;</p><p>- Tải source code về</p><p>- Lưu vào htdocs nếu dùng xampp</p><p>- Lưu vào www nếu dùng laragon</p><p>- Import database và import database sẵn có vào</p><p>&nbsp;</p>', 2, 10, 0, NULL, 'active', '2025-09-03 11:34:17', '2025-10-05 04:04:27'),
(8, '2', 'Full code app ứng dụng nghe nhạc online Java Music app mobile in Android Studio | Đồ án app nghe nhạc trực tuyến Music Player', 'http://localhost:8000/storage/uploads/2025/09/07/1R94VVHYWJ54UD1b2gIAZJbrOZC8Gl4Ta7znvv5V.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/FjavHnYfXxVRIrj4rTqxABsj8p8HZFVT0kzzK1sw.png\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/JFwkYMUQ79w3OajjICzEJYaaFqwau5eJnD5RolXH.png\"]', '3', '3', 'https://www.amazon.com/music/amazon-music-app', 'https://music.apple.com/us/new', 350000, 'danh sách bài hát và trình phát nhạc.', 'uy tín không mã độc', '<h4>Full code app ứng dụng nghe nhạc online app nghe nhạc Android bằng Java: danh sách bài hát và trình phát nhạc. Music app mobile in Android Studio. Đồ án app nghe nhạc ứng dụng music nghe nhạc online.</h4>', '<h4>1. Mở Android Studio và Mở Project</h4><ul><li>Bước 1: Mở&nbsp;Android Studio&nbsp;(đảm bảo bạn đang dùng phiên bản mới nhất).</li><li>Bước 2: Chọn&nbsp;\"New Project\"&nbsp;để tạo project mới hoặc&nbsp;\"Open\"&nbsp;để mở project có sẵn.</li><li>Bước 3: Nếu tạo mới, chọn template phù hợp (ví dụ:&nbsp;Empty Activity) và nhấn&nbsp;Next.</li><li>Bước 4: Đặt tên project, chọn&nbsp;Java/Kotlin&nbsp;và nhấn&nbsp;Finish.</li></ul><p>&nbsp;</p><h4>2. Cài Máy Ảo Pixel 7 Pro, API 33</h4><ul><li>Bước 1: Mở&nbsp;AVD Manager&nbsp;bằng cách vào:<ul><li>Tools&nbsp;→&nbsp;Device Manager&nbsp;(hoặc&nbsp;AVD Manager).</li></ul></li><li>Bước 2: Nhấn&nbsp;\"Create Device\".</li><li>Bước 3: Chọn&nbsp;Pixel 7 Pro&nbsp;và nhấn&nbsp;Next.</li><li>Bước 4: Chọn&nbsp;API Level 33&nbsp;(Android 13) và nhấn&nbsp;Next.</li><li>Bước 5: Nhấn&nbsp;Finish&nbsp;để hoàn tất.</li></ul><p>👉&nbsp;Lưu ý: Android Studio sẽ tự động tải và cài đặt các gói cần thiết, không cần cài gì thêm. 🚀</p>', 0, 2, 0, NULL, 'active', '2025-10-04 20:56:31', '2025-10-07 02:25:21'),
(9, '2', 'Unity Game Template - Survival Island', 'http://localhost:8000/storage/uploads/2025/09/07/7Bisd1A7A9dP9CCr1dgjCnEaxcyhvrO6prQuZdjy.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/HnG24wdkjsY2kjmMXdfZVpUJ7MZ5S3C3XdjMsyzC.png\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/OXKhX8zu6oBL483KmysJBULxx3n2wubQTOciOEBo.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/fbNGXZeKoHmJAmRyubpk0KDhIX6KVzP8FTyyFGxD.jpg\"]', '9', '2', 'https://boardgamegeek.com/boardgame/425428/survive-the-island', 'https://play.google.com/store/apps/details?id=com.islandgames.disea', 40300, 'This fully customizable survival template features resources, buildings, upgrades, land discovery, missions, rewards and much more! The perfect starting point for your next hit!', 'code uy tín chạy được', '<p>- Tải và cài đặt Unity Unity 6000.0.25f1</p><p>- Tạo thư mục và giải nén file project vào thư mục đó</p><p>- Sử dụng Unity hub để mở project</p><p>- Chọn scene Init để chạy game.</p>', '<p>- Tải và cài đặt Unity Unity 6000.0.25f1</p><p>- Tạo thư mục và giải nén file project vào thư mục đó</p><p>- Sử dụng Unity hub để mở project</p><p>- Chọn scene Init để chạy game.</p>', 1, 5, 0, NULL, 'active', '2025-09-06 21:07:03', '2025-10-05 04:03:25'),
(10, '2', 'Thương mại điện tử Multimart đầy đủ laravel react', 'http://localhost:8000/storage/uploads/2025/09/07/h3gHq4UcsjLXpcIPqfy2ulH3hsUypXs8NN3qCdKp.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/55AAU88Y0q8bWEcgsw929PNy1cPQFBRELJAP2kxp.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/wvNLWZ183QkrxQlqlInILP6R7QCXk6hXsaAOTPMN.jpg\"]', '0', '1', 'https://www.reddit.com/r/laravel/comments/znpgqw/best_laravel_ecommerce_project/?tl=vi', 'https://www.studocu.vn/vn/document/truong-cao-dang-thuc-hanh-fpt/du-an-1-fpt/pk02909/88522305', 50000, 'Đây là trang web thương mại điện tử đầy đủ được tạo bằng React (Frontend), Laravel (Dashboard), Resetapi (API), Dtabash (my SQL), v.v', 'uy tín , hic hic', '<p>Ứng dụng thương mại điện tử full-stack sử dụng React và Laravel, có thể tích hợp một số tính năng chính để nâng cao chức năng và trải nghiệm người dùng. Dưới đây là một số tính năng quan trọng có thể cân nhắc triển khai trong ứng dụng thương mại điện tử Multimart Full-stack React Laravel:<br>Đăng ký và Xác thực Người dùng: Cho phép người dùng đăng ký, tạo tài khoản và đăng nhập an toàn. Triển khai các cơ chế xác thực như xác minh email, băm mật khẩu và xác thực dựa trên mã thông báo để truy cập an toàn.</p><p>Danh mục sản phẩm: Tạo danh mục sản phẩm toàn diện hiển thị nhiều sản phẩm có sẵn để mua. Bao gồm các tính năng như hình ảnh sản phẩm, mô tả, giá cả và tùy chọn lọc để giúp người dùng tìm kiếm và duyệt sản phẩm dễ dàng.</p><p>Giỏ hàng: Triển khai chức năng giỏ hàng cho phép người dùng thêm sản phẩm vào giỏ hàng, cập nhật số lượng và xóa sản phẩm. Dữ liệu giỏ hàng được lưu trữ xuyên suốt các phiên để mang lại trải nghiệm liền mạch cho người dùng.</p><p>Tích hợp Cổng Thanh toán: Tích hợp cổng thanh toán để đảm bảo giao dịch trực tuyến an toàn. Các cổng thanh toán phổ biến bao gồm Stripe, PayPal hoặc Braintree. Hãy đảm bảo tích hợp an toàn, đáng tin cậy và hỗ trợ nhiều phương thức thanh toán.</p><p>Quản lý đơn hàng: Triển khai các tính năng cho phép người dùng đặt hàng, xem lịch sử đơn hàng và theo dõi trạng thái đơn hàng. Cung cấp thông tin cập nhật theo thời gian thực về quá trình xử lý đơn hàng, vận chuyển và giao hàng.</p>', '<p>Tài thư viện PHP:</p><p>&nbsp;</p><p>composer install</p><p>Tạo file .env (nếu chưa có) từ .env.example rồi cấu hình DB, APP_KEY:</p><p>&nbsp;</p><p>cp .env.example .env php artisan key:generate</p><p>Chạy migration (nếu có):</p><p>&nbsp;</p><p>php artisan migrate</p><p>Khởi động server Laravel:</p><p>&nbsp;</p><p>php artisan serve</p><p>→ Backend API chạy ở địa chỉ: http://127.0.0.1:8000</p>', 2, 12, 0, NULL, 'cancel', '2025-09-06 21:16:08', '2025-10-04 05:16:39'),
(11, '2', 'Share code website tour du lịch đặt phòng khách sạn Đặt phòng khách sạn đặt vé máy bay tour du lịch', 'http://localhost:8000/storage/uploads/2025/09/07/0vqMc3j1BrfgUVOyaE7mjyKO7sS4d3jlcWA4OaTb.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/hhe5SrDg10jWJ01X5eTd7EkUzRWRd09FcMam4pjb.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/92txBz1XCp8HncvkBfcme1jkaOrYDH4OrTykV0UW.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/07\\/gvTUE66x7lBDNyEpGEBKJkUpbOPcErAx3tEwJWmA.jpg\"]', '3', '1', 'https://tourbonphuong.com/booking', 'https://github.com/minhtapcodee/webSourceCode', 200000, 'Website cho các đại lý du lịch, đặt vé du lịch, công ty đặt tour, hoặc nhà điều hành tour. Đặt phòng khách sạn đặt vé máy bay booking tour booking hotel booking hotel booking flight.', 'uy tín chất lượng không mã độc', '<p>Tavelo là mẫu website rất phù hợp cho các đại lý du lịch, đặt vé du lịch, công ty đặt tour, hoặc nhà điều hành tour và các trang web liên quan.</p><p>Thiết kế hấp dẫn, đơn giản và gọn gàng sẽ đáp ứng hoàn hảo nhu cầu của bạn. Tavelo có mã nguồn được chú thích kỹ lưỡng, và mẫu thiết kế tinh tế sẽ giải đáp mọi thắc mắc của bạn.</p><p>Thiết kế đơn giản của Tavelo sẽ là một lợi thế cho bất kỳ trang web đặt vé du lịch nào, và mẫu này cung cấp rất nhiều tính năng tuyệt vời.</p><p>Hãy tận hưởng khả năng tùy chỉnh tuyệt vời cùng vô số tính năng, thành phần và cài đặt có sẵn cho trang web của bạn.</p><p>Dễ dàng tùy chỉnh ngôn ngữ Tiếng Việt, Tiếng Anh...</p><p>Sử dụng Tavelo của chúng tôi để tạo một trang web được trau chuốt, bắt mắt, thể hiện hiệu quả nền tảng đặt vé du lịch của bạn.</p>', '<p>Cài đặt công cụ chạy code:&nbsp;https://code.visualstudio.com/</p><p>Các công cụ extension trong vscode</p><p>&nbsp;</p><p>Tải source code về -&gt; giải nén -&gt; Mở source trong visua code&nbsp;</p><p>&nbsp;</p><p>Cần hỗ trợ chi tiết liên hệ mình qua zalo thông tin liên hệ sẽ hiển thị sau khi mua.</p>', 2, 38, 0, NULL, 'active', '2025-09-06 21:29:45', '2025-10-05 04:02:38'),
(12, '2', 'Website quản lý phòng khám đặt lịch khám bệnh quản lý bệnh nhân bác sĩ kê đơn thuốc PHP MYSQL', 'http://localhost:8000/storage/uploads/2025/09/10/HM2AZL61xWK45d7Zn4SoB4Zqe2UuQljy0clxhcyl.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/JINUfRyZjbvhwnsKAgKynSr2VkpbmbzPpnKzuSlo.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/AKf0ISnUqntFPnrqh5cMk4pYu37ae8oo7zPrgKaU.jpg\"]', '0', '0', 'https://bookingcare.vn/', 'https://github.com/search?q=spring%20boot%20angular&type=repositories', 0, 'Đặt lịch khám bệnh xem thông tin bác sĩ đơn thuốc Khoa và Phòng Khám lịch khám bệnh quản lý phòng khám.', 'uy tín không mã độc', '<p>Khách hàng (bệnh nhân)</p><p>- Đặt lịch khám bệnh</p><p>- Xem thông tin bác sĩ</p><p>- Xem bài viết, dịch vụ, liên hệ</p><p>&nbsp;</p><p>Quản trị viên</p><p>- Thống kê báo cáo</p><p>- Quản lý bác sĩ</p><p>- Quản lý bệnh nhân</p><p>- Quản lý đơn thuốc</p><p>- Quản lý thuốc</p><p>- Quản lý Khoa và Phòng Khám</p><p>&nbsp;</p><p>Bác sĩ</p><p>- Quản lý thông tin cá nhân</p><p>- Quản lý lịch khám bệnh</p><p>- Kê đơn thuốc cho bệnh nhân</p><p>- Thao xác trang thái lịch khám bệnh</p>', '<p>Cài đặt Xampp:</p><ul><li>Tiến hành import file database có sẵn ở trong source</li></ul><p>&nbsp;</p><h3>Import file database vào -&gt; chạy code theo dường dẫn -&gt;&nbsp;http://localhost/ + tên project</h3><p>&nbsp;</p><p>Tài khoản quản trị</p><p>admin - admin123456</p><p>&nbsp;</p><p>Tài khoản doctor</p><p>admin - admin123456</p><p>&nbsp;</p><p>Liên hệ với mình qua zalo để được hướng dẫn cài đặt nếu cần</p><p>Thông tin liên hệ sẽ hiển thị sau khi mua thành công</p>', 0, 1, 0, NULL, 'active', '2025-09-10 00:59:29', '2025-09-10 23:03:46'),
(13, '2', 'Hệ thống quản lý thư viện đơn giản nodejs', 'http://localhost:8000/storage/uploads/2025/09/10/lzvEv9xuC1v5gLXjwOIEFLNEFrBkjOvKGrPeU4jf.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/PESYM8sA0dXzIprJt02lU1qdeoGCbPMJOLaYVDXx.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/duaolYLhjrX75oghEHHZpx8QOeHgndEdVBJ8Kie1.jpg\"]', '1', '0', 'https://blog.luyencode.net/', 'https://github.com/search?q=spring%20boot%20angular&type=repositories', 0, 'Code có 1 số tính năng cơ bản có thể tham khảo, yêu cầu mượn sách trả phí, và báo cáo về sách  admin có 1 số chức năng quản lý đơn giản', 'uy tín', '<p>Code có 1 số tính năng cơ bản có thể tham khảo, yêu cầu mượn sách trả phí, và báo cáo về sách &nbsp;admin có 1 số chức năng quản lý đơn giản hihiihiiiii hahahahahahaaa</p>', '<p>gải nén, import csdl, login theo trong csdl</p>', 0, 1, 0, NULL, 'active', '2025-09-10 01:05:12', '2025-09-10 23:21:47'),
(14, '2', 'Đồ án Android Java - Ứng dụng đọc sách online (định dạng PDF) - Read Book Basic App', 'http://localhost:8000/storage/uploads/2025/09/10/fQzzbEPZK83hKu6lzhZ6xweZzCQIuxqObHk3V1zL.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/uzvhTN7wBricNCktVuQp2wLVeZgzWpQtS3uoTf7G.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/Lbv57rZRhHmEFXE0G7MvuIUn6iINXuYjd4EEY8un.jpg\"]', '8', '3', 'https://sharecode.vn/source-code/do%CC%80-a%CC%81n-android-java-ung-dung-do%CC%A3c-sa%CC%81ch-online-di%CC%A3nh-da%CC%A3ng-pdf-read-book-basic-app-42062.htm#anh-demo', 'https://sharecode.vn/source-code/do%CC%80-a%CC%81n-android-java-ung-dung-do%CC%A3c-sa%CC%81ch-online-di%CC%A3nh-da%CC%A3ng-pdf-read-book-basic-app-42062.htm', 0, 'Read Book Basic App là một ứng dụng đọc sách online (định dạng PDF) trên thiết bị di động Android', 'uy tín', '<ol><li>Màn hình Splash hiển thị trong vòng 3s, sau đó tự động chuyển vào trong màn hình chính ứng dụng</li><li>Tính năng sách theo tên (nhập keyword tìm kiếm)</li><li>Tính năng Slide Image: hiển thị những cuốn sách nổi bật, cứ sau 3s tự động chuyển sang slide tiếp theo</li><li>Hiển thị danh sách thể loại (Category), người dùng có thể click “View all” để xem danh sách tất cả các thể loại, click vào 1 category bất kể để xem list sách thuộc thể loại đó</li><li>Hiển thị 6 cuốn sách ngoài màn hình Home, người dùng có thể click “View all” để xem toàn bộ list sách trong database (tất cả dữ liệu đều realtime từ Firebase Database).</li><li>Menu Left hiển thị toàn bộ danh sách các thể loại (Category) và số lượng sách tưng ứng thuộc thể loại đó.</li><li>Tính năng đọc sách với định dạng PDF online, người dùng có thể chuyển Page khi đọc bằng cách vuốn màn hình, hoặc có thể phóng to/ thu nhỏ khi đọc.</li><li>Màn hình Feedback: giúp người dùng có thể gửi phản hồi, đóng góp ý kiến hoặc đánh giá khi trải nghiệm ứng dụng</li><li>Màn hình Contact: hiển thị thông tin chi tiết nhà phát triển và các phương thức liên lạc thông qua mạng xã hội: Facebook, Zalo, YouTube, Skype, Hotline, Mail…</li></ol><p>&nbsp;</p>', '<p>- Ngôn ngữ lập trình: Android Java</p><p>- Dự án được phát triển trên Android Studio bản mới nhất</p><p>- Nếu build source code bị lỗi trên các phiên bản Android Studio khác - mình sẽ hỗ trợ Free qua TeamView or Ultraview</p><p>- Nếu source code bị lỗi - mình sẽ hỗ trợ sửa lỗi free qua TeamView or Ultraview</p><p>- Nếu bạn muốn chuyển Realtime Database sang tài khoản Gmail của bạn - mình sẽ hỗ trợ trực tiếp qua TeamView or Ultraview</p>', 0, 0, 0, NULL, 'active', '2025-09-10 02:50:24', '2025-09-10 02:55:37'),
(15, '2', 'Coffee App - Dành cho người muốn học code flutter hay khám phá thêm kiến thức về flutter', 'http://localhost:8000/storage/uploads/2025/09/10/AacADLthzYsB1dYuJcNILRbZAMwvKlubsTcE4ami.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/chG8nPPx2bPQuSrYEdceObTJyS5pPBQLzLXKQ8PK.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/tkWsA8rp8onmzgVkJDodVOL9JgTlpcO7wL85OTHJ.jpg\"]', '8', '3', 'https://sharecode.vn/source-code/coffee-app-danh-cho-nguoi-muon-hoc-code-flutter-hay-kham-pha-them-kien-thuc-ve-flutter-43943.htm#anh-demo', 'https://sharecode.vn/source-code/coffee-app-danh-cho-nguoi-muon-hoc-code-flutter-hay-kham-pha-them-kien-thuc-ve-flutter-43943.htm', 0, '☕ Coffee App là ứng dụng Flutter hiện đại giúp đặt cà phê, quản lý giỏ hàng, đơn hàng, đặt bàn, khuyến mãi và thống kê doanh thu, kết nối dữ liệu thời gian thực với Firebase.', 'uy tín', '<h3><strong>Công nghệ sử dụng:</strong></h3><p><strong>Flutter</strong>: UI Framework đa nền tảng</p><p><strong>Firebase Firestore</strong>: Cơ sở dữ liệu thời gian thực NoSQL</p><p><strong>Firebase Authentication</strong>: Xác thực người dùng</p><p><strong>Firebase Cloud Functions (tuỳ chọn)</strong>: Xử lý logic backend</p><p><strong>Provider/Riverpod/Bloc</strong>: Quản lý trạng thái</p><p><strong>Fl_chart</strong>: Biểu đồ thống kê</p><h2>🌐 <strong>Chức năng người dùng (Customer)</strong></h2><h3>1. 🔐 <strong>Xác thực</strong></h3><p><strong>Đăng nhập / Đăng ký</strong>: Email + Mật khẩu, Firebase Authentication</p><p><strong>Đăng xuất</strong>: Huỷ phiên và điều hướng về màn hình đăng nhập</p><h3>2. 🛍️ <strong>Mua hàng</strong></h3><p><strong>Xem danh sách sản phẩm</strong>: Giao diện grid hoặc list, phân trang</p><p><strong>Chi tiết sản phẩm</strong>: Hình ảnh, mô tả, giá, loại, xếp hạng</p><p><strong>Tìm kiếm</strong>: Theo <strong>tên</strong> hoặc <strong>loại sản phẩm</strong> (có hỗ trợ gợi ý real-time)</p><p><strong>Chuyển darkmode/lightmode</strong>: Hỗ trợ thay đổi chủ đề</p><p><strong>Thêm vào giỏ hàng</strong>: Tăng/giảm số lượng</p><p><strong>Chuyển đến giỏ hàng</strong>: Hiển thị danh sách + tổng tiền</p><p><strong>Thanh toán</strong>: Tạo đơn hàng, trừ số lượng tồn kho</p>', '<p>📁 <strong>1. CÀI ĐẶT FLUTTER (kèm Dart)</strong></p><h3>✅ Cách 1: <strong>Tải file .zip thủ công</strong> (đơn giản, phổ biến)</h3><h4>📥 Bước 1: Tải Flutter</h4><p>Truy cập: <a href=\"https://docs.flutter.dev/get-started/install/windows\">https://docs.flutter.dev/get-started/install/windows</a></p><p>Tải file .zip bản mới nhất, ví dụ:<br>👉 flutter_windows_&lt;version&gt;-stable.zip</p><h4>🗂 Bước 2: Giải nén Flutter</h4><p>Giải nén vào thư mục, ví dụ:<br>👉 C:\\tools\\flutter</p><blockquote><p>⚠️ <strong>Lưu ý</strong>: Không cài vào C:\\Program Files vì sẽ gây lỗi phân quyền.</p></blockquote>', 0, 2, 0, NULL, 'active', '2025-09-10 02:55:26', '2025-10-04 23:02:05'),
(16, '2', 'Share code ứng dụng bán quần áo phụ kiện Java Firebase | Dự án mobile app clothes Đồ án app bán quần áo phụ kiện', 'http://localhost:8000/storage/uploads/2025/09/10/hgVswDTAy8hNJ4r95oZ5R0NjKwefmXtetmthzHh5.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/p7BBtEckimZhsXpD5iO6pH600UxD7lrxwVsqBWzI.jpg\",\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/10\\/Rmz87gkQu6PAUU0A22cJgqPYYWygUS0PFbVm9Mae.jpg\"]', '3', '0', 'https://sharecode.vn/source-code/share-code-ung-dung-ban-quan-ao-phu-kien-44546.htm#anh-demo', 'https://sharecode.vn/source-code/share-code-ung-dung-ban-quan-ao-phu-kien-44546.htm#anh-demo', 0, 'Share code ứng dụng bán quần áo phụ kiện Java Firebase. Dự án mobile app clothes. Online Shop app mobile. Đồ án app bán quần áo phụ kiện giày dép sử dụng ngôn ngữ Java và Firebase.', 'uy tín', '<p>Share code ứng dụng bán quần áo phụ kiện Java Firebase. Dự án mobile app clothes. Online Shop app mobile. Đồ án app bán quần áo phụ kiện giày dép sử dụng ngôn ngữ Java và Firebase.</p><p>📁 Source code phù hợp với:</p><p>Người mới học lập trình Android hiện đại.</p><p>Các bạn muốn xây dựng ứng dụng bán hàng, thương mại điện tử</p><p>Tham khảo kiến trúc Java app</p>', '<h4>1. Mở Android Studio và Mở Project</h4><ul><li>Bước 1: Mở&nbsp;Android Studio&nbsp;(đảm bảo bạn đang dùng phiên bản mới nhất).</li><li>Bước 2: Chọn&nbsp;\"New Project\"&nbsp;để tạo project mới hoặc&nbsp;\"Open\"&nbsp;để mở project có sẵn.</li><li>Bước 3: Nếu tạo mới, chọn template phù hợp (ví dụ:&nbsp;Empty Activity) và nhấn&nbsp;Next.</li><li>Bước 4: Đặt tên project, chọn&nbsp;Java/Kotlin&nbsp;và nhấn&nbsp;Finish.</li></ul><p>&nbsp;</p><h4>2. Cài Máy Ảo Pixel 7 Pro, API 33</h4><ul><li>Bước 1: Mở&nbsp;AVD Manager&nbsp;bằng cách vào:<ul><li>Tools&nbsp;→&nbsp;Device Manager&nbsp;(hoặc&nbsp;AVD Manager).</li></ul></li><li>Bước 2: Nhấn&nbsp;\"Create Device\".</li><li>Bước 3: Chọn&nbsp;Pixel 7 Pro&nbsp;và nhấn&nbsp;Next.</li><li>Bước 4: Chọn&nbsp;API Level 33&nbsp;(Android 13) và nhấn&nbsp;Next.</li><li>Bước 5: Nhấn&nbsp;Finish&nbsp;để hoàn tất.</li></ul><p>&nbsp;</p>', 0, 0, 0, NULL, 'active', '2025-10-02 03:06:29', '2025-09-10 03:06:40'),
(17, '2', 'g', 'http://localhost:8000/storage/uploads/2025/09/25/jAcLpX8R69HF90JyCHmlV4HekH6jk06oGqfqFWdY.png', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/09\\/25\\/5pUzL7KduDCOVI1TMIVn8tzpQiYYn3bU8f9GOTHF.png\"]', '0', '0', 'https://sharecode.vn/source-code/coffee-app-danh-cho-nguoi-muon-hoc-code-flutter-hay-kham-pha-them-kien-thuc-ve-flutter-43943.htm#anh-demo', 'https://my.payos.vn/1d85d531944011f08d570242ac110002/create-payment-link', 350000, 'dsfgh', '7rujghb', '<p>fhj</p>', '<p>hvbn</p>', 0, 8, 0, NULL, 'active', '2025-09-24 23:26:17', '2025-10-05 04:00:27'),
(18, '2', 'kjh', 'http://localhost:8000/storage/uploads/2025/10/04/uo0uLDdywUDSe7Auf7Vmut409W1plNI7q0NQYIBO.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/10\\/04\\/yCxDNIn1LfpdzJAasj6miaeGgkA4jYLb09ItJs3F.jpg\"]', '0', '0', 'https://www.youtube.com/watch?v=Z3QNEHGDJDo&list=RDZ3QNEHGDJDo&start_radio=1', 'https://www.youtube.com/watch?v=Z3QNEHGDJDo&list=RDZ3QNEHGDJDo&start_radio=1', 350000, 'dsfgh', '7rujghb', '<p>b n</p>', '<p>&nbsp;njh</p>', 1, 7, 0, NULL, 'active', '2025-10-04 13:37:10', '2025-10-07 02:26:26'),
(19, '3', 'ngon ngon', 'http://localhost:8000/storage/uploads/2025/10/05/taxFMdCJLof3DxoVP6MiSf9OOW4DkZxL4HJpBPWN.jpg', '[\"http:\\/\\/localhost:8000\\/storage\\/uploads\\/2025\\/10\\/05\\/npTi5ldmBp57QsInFYVMwWIJLNXRVD4fEtLxTvP3.jpg\"]', '0', '0', 'https://sharecode.vn/source-code/share-code-ung-dung-ban-quan-ao-phu-kien-44546.htm#anh-demo', 'https://sharecode.vn/source-code/coffee-app-danh-cho-nguoi-muon-hoc-code-flutter-hay-kham-pha-them-kien-thuc-ve-flutter-43943.htm', 200000, 'dsd', 'sdsd', '<p>sddsd</p>', '<p>sdsd</p>', 0, 2, 0, NULL, 'active', '2025-10-05 10:02:55', '2025-10-07 02:28:19'),
(20, '13', 'https://sharecode.vn/source-code/share-code-ung-dung-ban-quan-ao-phu-kien-44546.htm#anh-demo', 'http://localhost:8000/storage/uploads/2025/10/05/a3TlNxyrybaPuW6nLf46NTw5LRFCuBoFcnPRXfKC.jpg', '[]', '0', '0', 'https://sharecode.vn/source-code/coffee-app-danh-cho-nguoi-muon-hoc-code-flutter-hay-kham-pha-them-kien-thuc-ve-flutter-43943.htm#anh-demo', 'https://sharecode.vn/source-code/coffee-app-danh-cho-nguoi-muon-hoc-code-flutter-hay-kham-pha-them-kien-thuc-ve-flutter-43943.htm', 0, 'á', 'á', '<p>asa</p>', '<p>asas</p>', 0, 0, 0, NULL, 'pending', '2025-10-05 10:07:20', '2025-10-05 10:07:20');

--
-- Triggers `product`
--
DELIMITER $$
CREATE TRIGGER `after_product_insert` BEFORE INSERT ON `product` FOR EACH ROW BEGIN
    DECLARE admin_id BIGINT;
    DECLARE user_balance INT;
    DECLARE half_price INT;

    -- Lấy ID admin (người nhận tiền)
    SELECT id INTO admin_id FROM users WHERE role = 'admin' LIMIT 1;

    -- Tính 50% giá sản phẩm
    SET half_price = NEW.price * 0.5;

    -- Lấy số dư hiện tại của người đăng
    SELECT balance INTO user_balance FROM users WHERE id = CAST(NEW.UserID AS UNSIGNED);

    -- Kiểm tra số dư đủ hay không
    IF user_balance < half_price THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Số dư không đủ để đăng sản phẩm. Vui lòng nạp thêm tiền!';
    ELSE
        -- Trừ tiền người đăng
        UPDATE users
        SET balance = balance - half_price
        WHERE id = CAST(NEW.UserID AS UNSIGNED);

        -- Cộng tiền admin
        UPDATE users
        SET balance = balance + half_price
        WHERE id = admin_id;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `UserID` varchar(255) NOT NULL,
  `StoreID` varchar(255) DEFAULT NULL,
  `ProductID` varchar(255) DEFAULT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`id`, `UserID`, `StoreID`, `ProductID`, `title`, `content`, `status`, `created_at`, `updated_at`) VALUES
(1, '2', '3', '6', 'Báo lỗi code', 'nnnn', 'done', '2025-09-10 20:26:57', '2025-09-16 01:32:04'),
(2, '2', '3', '6', 'Báo vi phạm bản quyền', 'jjjj', 'done', '2025-09-10 20:27:09', '2025-09-16 01:32:30'),
(3, '2', '4', '3', 'Báo lỗi code', 'nnwer', 'pending', '2025-09-10 20:29:44', '2025-09-10 20:29:44'),
(4, '2', '2', '10', 'Báo vi phạm bản quyền', 'jnn', 'pending', '2025-09-10 23:02:36', '2025-09-10 23:02:36'),
(5, '2', '2', '10', 'Báo lỗi code', 'nm', 'pending', '2025-09-10 23:02:43', '2025-09-10 23:02:43');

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
('dHZKiQlVs3FRsfVsa7A5gZ3T9jxpSOundnrf3wvN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiU1hNN0RVbGp1VDVVQ0ZHZ1Y3cHYxa1BScG9qUHJIQkd0RWRHdUZkdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL2ZhY2Vib29rL3JlZGlyZWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1OiJzdGF0ZSI7czo0MDoiZWtsRWtjYWRCQkVDbnhGdmhORFRWZmRaZ2JucG9YV1hhalExdDY5cSI7fQ==', 1759828890),
('ZU1z7ty5pNBksEukoB0iGgntqhjJ8sCv4tKsUEYM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQUphbEZZU3QzS2pUanIySjRzeVZIUWE2bHRhVmxJWEZYSnJOVDF5UiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hdXRoL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1759829682);

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_title` varchar(255) DEFAULT NULL,
  `site_logo` varchar(255) DEFAULT NULL,
  `site_favicon` varchar(255) DEFAULT NULL,
  `site_description` text DEFAULT NULL,
  `site_keywords` text DEFAULT NULL,
  `site_company` varchar(255) DEFAULT NULL,
  `site_time` varchar(255) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `telegram_link` varchar(255) DEFAULT NULL,
  `zalo_link` varchar(255) DEFAULT NULL,
  `google_analytics` varchar(255) DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `site_title`, `site_logo`, `site_favicon`, `site_description`, `site_keywords`, `site_company`, `site_time`, `contact_email`, `contact_phone`, `facebook_link`, `telegram_link`, `zalo_link`, `google_analytics`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 'Source House', NULL, NULL, 'minh code dạo', NULL, 'Hunre', 'full time', 'huynhvietanhminh2004@gmail.com', '0389898209', 'https://web.facebook.com/jack.phuongtuan1204', 'https://copilot.microsoft.com/chats/y3H6Q2VRh5r3BGcshrV8r', 'https://chat.zalo.me/', NULL, 'a79675ba4801a8d', '2025-08-13 22:48:42', '2025-09-07 20:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE `ticket` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `UserID` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` enum('pending','success') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket`
--

INSERT INTO `ticket` (`id`, `UserID`, `title`, `contact`, `content`, `status`, `created_at`, `updated_at`) VALUES
(1, '3', 'hi', 'ffff', '<h2>vzvvddd</h2>', 'success', '2025-08-15 08:16:39', '2025-08-17 09:10:32'),
(2, '2', 'Im here', 'ffff', '<p>Thùy Linh cute cắn tui</p>', 'success', '2025-08-19 00:11:39', '2025-08-19 00:12:39'),
(3, '2', 'fgjhkj', 'tdrcfhv', '<p>xgchgvj</p>', 'success', '2025-09-24 19:56:27', '2025-09-24 19:57:10');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) NOT NULL,
  `sepay_id` bigint(20) NOT NULL,
  `gateway` varchar(100) DEFAULT NULL,
  `transaction_date` datetime DEFAULT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `sub_account` varchar(50) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `transfer_type` enum('in','out') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `transfer_amount` bigint(20) DEFAULT NULL,
  `reference_code` varchar(100) DEFAULT NULL,
  `accumulated` bigint(20) DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `sepay_id`, `gateway`, `transaction_date`, `account_number`, `sub_account`, `code`, `content`, `transfer_type`, `description`, `transfer_amount`, `reference_code`, `accumulated`, `email`, `created_at`, `updated_at`) VALUES
(1, 25194274, 'VietinBank', '2025-10-04 00:35:23', '106603181204', NULL, NULL, 'CT DEN:922652725711 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:922652725711 SEVQRanhminhtiktoker1gmailcom', 3000, '140S25A064SHAD45', 207253, 'anhminhtiktoker1@gmail.com', '2025-10-03 10:35:25', '2025-10-03 19:00:51'),
(2, 25194953, 'VietinBank', '2025-10-04 00:54:31', '106603181204', NULL, NULL, 'CT DI:527700746454 SEVQR', 'out', 'BankAPINotify CT DI:527700746454 SEVQR', 15000, '140S25A065HRVPBL', 192253, NULL, '2025-10-03 10:54:33', '2025-10-03 10:54:33'),
(3, 25197018, 'VietinBank', '2025-10-04 02:08:14', '106603181204', NULL, NULL, 'CT DEN:140T25A068D3UJG4 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:140T25A068D3UJG4 SEVQRanhminhtiktoker1gmailcom', 2000, '140T25A068D3UJG4', 194253, 'anhminhtiktoker1@gmail.com', '2025-10-03 12:08:19', '2025-10-03 12:08:19'),
(6, 25211135, 'VietinBank', '2025-10-04 09:05:38', '106603181204', NULL, NULL, 'CT DEN:536691682983 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:536691682983 SEVQRanhminhtiktoker1gmailcom', 3211, '140S25A052NQ723A', 202464, 'anhminhtiktoker1@gmail.com', '2025-10-03 19:05:39', '2025-10-03 19:05:39'),
(7, 25213411, 'VietinBank', '2025-10-04 09:28:45', '106603181204', NULL, NULL, 'CT DEN:140T25A053K84000 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:140T25A053K84000 SEVQRanhminhtiktoker1gmailcom', 4321, '140T25A053K84000', 206785, 'anhminhtiktoker1@gmail.com', '2025-10-03 19:28:46', '2025-10-03 19:28:46'),
(8, 25215000, 'VietinBank', '2025-01-15 10:30:00', '106603181204', NULL, NULL, 'CT DEN:123456789101 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:123456789101 SEVQRanhminhtiktoker1gmailcom', 5000, '140T25A054J89012', 211785, 'anhminhtiktoker1@gmail.com', '2025-01-14 20:30:00', '2025-01-14 20:30:00'),
(9, 25216000, 'VietinBank', '2025-01-20 14:45:00', '106603181204', NULL, NULL, 'CT DI:987654321202 SEVQR', 'out', 'BankAPINotify CT DI:987654321202 SEVQR', 2000, '140S25A055K90123', 209785, 'anhminhtiktoker1@gmail.com', '2025-01-20 00:45:00', '2025-01-20 00:45:00'),
(10, 25217000, 'Vietcombank', '2025-02-05 09:15:00', '106603181204', NULL, NULL, 'CT DEN:456789123303 SEVQRuser2gmailcom', 'in', 'BankAPINotify CT DEN:456789123303 SEVQRuser2gmailcom', 7500, '140T25A056L01234', 217285, 'user2@gmail.com', '2025-02-04 19:15:00', '2025-02-04 19:15:00'),
(11, 25218000, 'VietinBank', '2025-02-12 16:20:00', '106603181204', NULL, NULL, 'CT DI:654321987404 SEVQR', 'out', 'BankAPINotify CT DI:654321987404 SEVQR', 3000, '140S25A057M12345', 214285, 'anhminhtiktoker1@gmail.com', '2025-02-12 02:20:00', '2025-02-12 02:20:00'),
(12, 25219000, 'Techcombank', '2025-03-01 11:00:00', '106603181204', NULL, NULL, 'CT DEN:789123456505 SEVQRuser3gmailcom', 'in', 'BankAPINotify CT DEN:789123456505 SEVQRuser3gmailcom', 10000, '140T25A058N23456', 224285, 'user3@gmail.com', '2025-02-28 21:00:00', '2025-02-28 21:00:00'),
(13, 25220000, 'VietinBank', '2025-03-15 13:30:00', '106603181204', NULL, NULL, 'CT DI:321987654606 SEVQR', 'out', 'BankAPINotify CT DI:321987654606 SEVQR', 4000, '140S25A059O34567', 220285, 'anhminhtiktoker1@gmail.com', '2025-03-14 23:30:00', '2025-03-14 23:30:00'),
(14, 25221000, 'VietinBank', '2025-04-10 08:50:00', '106603181204', NULL, NULL, 'CT DEN:147258369707 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:147258369707 SEVQRanhminhtiktoker1gmailcom', 6000, '140T25A060P45678', 226285, 'anhminhtiktoker1@gmail.com', '2025-04-09 18:50:00', '2025-04-09 18:50:00'),
(15, 25222000, 'Vietcombank', '2025-04-25 17:10:00', '106603181204', NULL, NULL, 'CT DI:258369147808 SEVQR', 'out', 'BankAPINotify CT DI:258369147808 SEVQR', 2500, '140S25A061Q56789', 223785, 'user2@gmail.com', '2025-04-25 03:10:00', '2025-04-25 03:10:00'),
(16, 25223000, 'Techcombank', '2025-05-03 12:00:00', '106603181204', NULL, NULL, 'CT DEN:369147258909 SEVQRuser3gmailcom', 'in', 'BankAPINotify CT DEN:369147258909 SEVQRuser3gmailcom', 8000, '140T25A062R67890', 231785, 'user3@gmail.com', '2025-05-02 22:00:00', '2025-05-02 22:00:00'),
(17, 25224000, 'VietinBank', '2025-05-20 15:40:00', '106603181204', NULL, NULL, 'CT DI:741852963010 SEVQR', 'out', 'BankAPINotify CT DI:741852963010 SEVQR', 5000, '140S25A063S78901', 226785, 'anhminhtiktoker1@gmail.com', '2025-05-20 01:40:00', '2025-05-20 01:40:00'),
(18, 25225000, 'VietinBank', '2025-06-08 09:25:00', '106603181204', NULL, NULL, 'CT DEN:852963741111 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:852963741111 SEVQRanhminhtiktoker1gmailcom', 12000, '140T25A064T89012', 238785, 'anhminhtiktoker1@gmail.com', '2025-06-07 19:25:00', '2025-06-07 19:25:00'),
(19, 25226000, 'Vietcombank', '2025-06-15 14:00:00', '106603181204', NULL, NULL, 'CT DI:963741852212 SEVQR', 'out', 'BankAPINotify CT DI:963741852212 SEVQR', 3000, '140S25A065U90123', 235785, 'user2@gmail.com', '2025-06-15 00:00:00', '2025-06-15 00:00:00'),
(20, 25227000, 'Techcombank', '2025-07-10 10:15:00', '106603181204', NULL, NULL, 'CT DEN:159753486313 SEVQRuser3gmailcom', 'in', 'BankAPINotify CT DEN:159753486313 SEVQRuser3gmailcom', 9000, '140T25A066V01234', 244785, 'user3@gmail.com', '2025-07-09 20:15:00', '2025-07-09 20:15:00'),
(21, 25228000, 'VietinBank', '2025-08-05 11:30:00', '106603181204', NULL, NULL, 'CT DEN:357951684414 SEVQRanhminhtiktoker1gmailcom', 'in', 'BankAPINotify CT DEN:357951684414 SEVQRanhminhtiktoker1gmailcom', 15000, '140T25A067W12345', 259785, 'anhminhtiktoker1@gmail.com', '2025-08-04 21:30:00', '2025-08-04 21:30:00'),
(22, 25229000, 'VietinBank', '2025-09-20 16:50:00', '106603181204', NULL, NULL, 'CT DI:753951684515 SEVQR', 'out', 'BankAPINotify CT DI:753951684515 SEVQR', 7000, '140S25A068X23456', 252785, 'anhminhtiktoker1@gmail.com', '2025-09-20 02:50:00', '2025-09-20 02:50:00');

--
-- Triggers `transactions`
--
DELIMITER $$
CREATE TRIGGER `after_transaction_insert` AFTER INSERT ON `transactions` FOR EACH ROW BEGIN
    -- Nếu là giao dịch 'in' thì cộng vào income và balance
    IF NEW.transfer_type = 'in' THEN
        UPDATE users
        SET 
            income = income + NEW.transfer_amount,
            balance = balance + NEW.transfer_amount,
            transaction = transaction + NEW.transfer_amount
        WHERE email = NEW.email;
    END IF;

    -- Nếu là giao dịch 'out' thì trừ balance
    IF NEW.transfer_type = 'out' THEN
        UPDATE users
        SET 
            balance = balance - NEW.transfer_amount,
            transaction = transaction + NEW.transfer_amount
        WHERE email = NEW.email;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) NOT NULL DEFAULT '/assets/img/user.png',
  `fullname` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `followers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`followers`)),
  `following` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`following`)),
  `follow_total` int(11) NOT NULL DEFAULT 0,
  `product_upload` int(11) NOT NULL DEFAULT 0,
  `product_sell` int(11) NOT NULL DEFAULT 0,
  `product_saved` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`product_saved`)),
  `product_saved_total` int(11) NOT NULL DEFAULT 0,
  `verify` tinyint(4) NOT NULL DEFAULT 0,
  `income` int(11) NOT NULL DEFAULT 0,
  `transaction` int(11) NOT NULL DEFAULT 0,
  `balance` int(11) NOT NULL DEFAULT 0,
  `role` enum('member','admin') DEFAULT 'member',
  `status` enum('active','lock') NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `facebook_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `avatar`, `fullname`, `phone`, `email`, `email_verified_at`, `password`, `followers`, `following`, `follow_total`, `product_upload`, `product_sell`, `product_saved`, `product_saved_total`, `verify`, `income`, `transaction`, `balance`, `role`, `status`, `remember_token`, `created_at`, `updated_at`, `google_id`, `facebook_id`) VALUES
(2, NULL, 'avatars/2025/08/23/5bI8Qa9LLapvoxfH1heVZ7KkCxizucr47YxkXzww.png', 'admin', '0389888209', 'anhminhtiktoker1@gmail.com', NULL, '$2y$12$n149D6ozs9hg1YR35l9Q9.ZZ2.aHkegZ07XexMilwwZxnWAMCkrD6', '[3,4]', '[\"3\",\"4\"]', 0, 0, 16, '[3,4,5,12]', 0, 0, 355532, 176532, 3774532, 'admin', 'active', NULL, '2025-08-13 22:50:29', '2025-10-05 04:53:58', NULL, NULL),
(3, NULL, 'avatars/2025/08/23/p9mu2TKSXZSdYF4AShcyv0hwz4eEmr7InKXT33iF.jpg', 'minh anhhh11', '0389888299', 'anhminhtiktoke@gmail.com', NULL, '$2y$12$owVAyYBXDMYf25BRasBEYOJ6HlNqZ5I8mLMiCr4TV8xuVUmCzZBY2', '[2]', '[\"2\"]', 0, 0, 5, '[2,4,7]', 0, 0, 10000, 10000, 12245678, 'member', 'active', NULL, '2025-08-15 08:06:25', '2025-10-05 04:04:56', NULL, NULL),
(4, NULL, 'avatars/2025/08/25/ZCD9eWPvEsfokPIEZL6YFBiAv3Ij344tkLvlkRpK.jpg', 'huynh vet anh minh', '0388888888', '75ggr@gmail.com', NULL, '$2y$12$.ZdtamnW.raMuqvNmUzyj.TNUQljUAWowiZ3VQ.p8XomxH7yxysRe', '[2]', '[\"2\"]', 0, 0, 4, '[4,2]', 0, 0, 1260000, 1260000, 1050000, 'member', 'active', NULL, '2025-08-17 23:05:15', '2025-10-05 04:53:58', NULL, NULL),
(5, NULL, 'avatars/2025/08/23/07sYibi2InBQd0qsBDfptWNJyrlPjBP0jhGynYhS.jpg', 'guest2', '0389898200', 'minh1@gmail.com', NULL, '$2y$12$/mLW90oIV4x2BnIQbmIZc.tZfXLMsyMkX.sGuga.Y7YkaHAS5rm/e', NULL, NULL, 0, 0, 0, '[4]', 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-08-22 20:31:45', '2025-08-24 23:58:07', NULL, NULL),
(6, NULL, '/assets/img/user.png', 'minh1', '0389898201', 'minh3@gmail.com', NULL, '$2y$12$xCwZYXqAikJ1Ni7KppI/yOqR5Z.q.8pqO2Tmxq2UkRGNam1UAgrwO', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 1000000, 'member', 'active', NULL, '2025-08-25 01:38:49', '2025-08-25 01:45:50', NULL, NULL),
(7, NULL, '/assets/img/user.png', 'minh2', '0389898202', 'minh2@gmail.com', NULL, '$2y$12$GkEDQpM9bwJ0./ng4OQcq.Rw.8BuEBq/h9MfHa2TE4mALIFmxm7Va', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 1000000, 'member', 'active', NULL, '2025-08-25 01:46:56', '2025-08-25 01:51:56', NULL, NULL),
(8, NULL, '/assets/img/user.png', 'minh3', '0389898203', 'minh4@gmail.com', NULL, '$2y$12$9yTeECEuAmm9xzDiXZikHO9ze4m6uQcw7na8Rzbzh5JeAa8v89UN6', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 1000000, 'member', 'active', NULL, '2025-08-25 01:53:03', '2025-08-25 01:54:59', NULL, NULL),
(9, NULL, '/assets/img/user.png', 'minh4', '0389898205', 'minh5@gmail.com', NULL, '$2y$12$0/t1qOYwH79ljEEIwETA8.q1a.ZxXmdh95mEAvkN7LsHdNzN3D0hC', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 995000, 'member', 'active', NULL, '2025-08-25 01:56:01', '2025-08-25 02:00:16', NULL, NULL),
(11, NULL, '/assets/img/user.png', 'nhuong', '037323334', '22111060965@gmail.com', NULL, '$2y$12$YYIybn695jBVYNbJeUAV.ugoW0Qf2dncsB7.vdpjRqSa3YmscfWzO', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-09-11 19:23:22', '2025-09-11 19:23:22', NULL, NULL),
(13, NULL, '/assets/img/user.png', 'minh anhhh22', '0389878209', 'anhminhtiktoker4@gmail.com', NULL, '$2y$12$kCLrM64Kqgm4PE5WKMJyYeQDK7cmEgTHDF2P7j2qE5t1oR7IT4F4W', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-09-11 20:12:58', '2025-09-11 20:12:58', NULL, NULL),
(15, NULL, 'https://platform-lookaside.fbsbx.com/platform/profilepic/?asid=1738873500848562&width=1920&ext=1762420903&hash=AT8wfOexWcDTmLQsxSyzERrS', 'Anh Minh', '0389898209', 'anhminhtiktoker@gmail.com', NULL, '$2y$12$HLfRQxJFbQaFeUBbhkAG3e/oMao85quG13Tz5Klqr861h//rp8mvC', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-09-11 20:51:08', '2025-10-07 02:21:42', NULL, NULL),
(17, NULL, 'https://lh3.googleusercontent.com/a/ACg8ocJvdA-v7GljN0D12KKZrWZrcyaYpZFY9TAVwJEMUFbiH5o5dxTA=s96-c', 'Huỳnh Minh', '0389898209', 'huynhvietanhminh2004@gmail.com', '2025-09-11 21:00:10', '$2y$12$R3lfk9naSzsu3yJSCIv.D.MqeHwBcr4BncwmZQi29FUk11YqCJPVq', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-09-11 20:59:30', '2025-09-24 18:43:28', NULL, NULL),
(18, NULL, '/assets/img/user.png', 'nhuongha', '0372827287', 'hathanhnhuong28072003@gmail.com', NULL, '$2y$12$sz76bS.wHXYZxwIXi0Ncce/56.xBjIekrrG8.PQnOG7jKX07VbKeW', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-09-11 21:02:23', '2025-09-11 21:02:23', NULL, NULL),
(19, NULL, 'https://lh3.googleusercontent.com/a/ACg8ocLGXjts1zhO4Wz_VyvwigxR5il-JOZvAicvoWv01kN6-WvKSw=s96-c', 'Sale nhà Minh', '0389898209', 'minhsalenha@gmail.com', NULL, '$2y$12$JBLlqVUlQEH49pqZF.CJbuX7tcaU5KOyO9Hwb1L0sIITpEoGlnemu', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-09-11 23:52:31', '2025-09-12 00:46:47', NULL, NULL),
(22, NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIgktHVEQ0SDYmMLi4ZkqqLo1kRxirYrqHvNnvhXqwnaRcRcA=s96-c', 'MINH HUYNH VIET ANH', '0987651341', '22111061323@hunre.edu.vn', '2025-09-24 01:42:22', '$2y$12$MIGLPk7YnuHklsnHyZTN.umQN.nNd8SgJnPSxzbZKKfOPcWmjQP3e', NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 'member', 'active', NULL, '2025-09-24 01:37:13', '2025-09-24 01:42:22', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `discount` decimal(8,2) NOT NULL,
  `expires_at` datetime NOT NULL,
  `max_uses` int(11) NOT NULL DEFAULT 1,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `discount`, `expires_at`, `max_uses`, `used_count`, `created_at`, `updated_at`) VALUES
(1, 'anhminh', 10.00, '2025-08-23 00:00:00', 20, 2, '2025-08-17 23:11:55', '2025-08-18 23:10:45'),
(2, 'thuylinh', 50.00, '2025-08-30 00:00:00', 30, 4, '2025-08-19 00:13:36', '2025-08-25 02:00:16'),
(3, 'hanhuong', 50.00, '2025-10-03 00:00:00', 40, 2, '2025-09-07 20:06:11', '2025-09-09 23:45:19');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw`
--

CREATE TABLE `withdraw` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `UserID` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `bank` varchar(255) NOT NULL,
  `account` varchar(255) NOT NULL,
  `balance` text NOT NULL,
  `note` text DEFAULT NULL,
  `status` enum('pending','success','cancel') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `withdraw`
--

INSERT INTO `withdraw` (`id`, `UserID`, `fullname`, `bank`, `account`, `balance`, `note`, `status`, `created_at`, `updated_at`) VALUES
(1, '2', 'HUYNH VIET ANH MINH', 'MB', '07665666131812', '300000', 'AHIHI', 'success', '2025-09-07 09:47:09', '2025-09-07 09:47:34'),
(2, '2', 'minh', 'mbbank', '09897654567', '500000', 'vb mnhjbjh', 'success', '2025-09-24 19:58:45', '2025-09-24 19:59:53'),
(3, '2', 'minh', 'mbbank', '09897654567', '500000', 'vghj', 'success', '2025-09-24 20:09:06', '2025-09-24 20:09:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank`
--
ALTER TABLE `bank`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `keyword`
--
ALTER TABLE `keyword`
  ADD PRIMARY KEY (`id`),
  ADD KEY `keyword_keyword_index` (`keyword`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notify`
--
ALTER TABLE `notify`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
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
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_google_id_unique` (`google_id`),
  ADD UNIQUE KEY `facebook_id` (`facebook_id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`);

--
-- Indexes for table `withdraw`
--
ALTER TABLE `withdraw`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bank`
--
ALTER TABLE `bank`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
-- AUTO_INCREMENT for table `keyword`
--
ALTER TABLE `keyword`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notify`
--
ALTER TABLE `notify`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `withdraw`
--
ALTER TABLE `withdraw`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
