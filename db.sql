-- Khởi tạo cơ sở dữ liệu cho ứng dụng Ôn tập song ngữ (CodeIgniter 3)
-- Khớp với cấu hình trong application/config/database.php (database = 'english')

CREATE DATABASE IF NOT EXISTS `english`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `english`;

-- --------------------------------------------------------
-- Bảng `essays`: Lưu trữ danh sách bài văn song ngữ
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `essays` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content_en` LONGTEXT NOT NULL,
  `content_vi` LONGTEXT NOT NULL,
  `word_count` INT(11) NOT NULL DEFAULT 0,
  `practice_count` INT(11) NOT NULL DEFAULT 0,
  `last_score` DECIMAL(5,2) DEFAULT NULL,
  `last_practice_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_essays_created_at` (`created_at`),
  KEY `idx_essays_last_practice_at` (`last_practice_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Bảng `practice_logs`: Lưu lịch sử các lần luyện tập
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `practice_logs` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `essay_id` INT(11) UNSIGNED NOT NULL,
  `mode` VARCHAR(50) NOT NULL COMMENT 'writing, cloze, flashcard',
  `score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `duration_seconds` INT(11) NOT NULL DEFAULT 0,
  `practiced_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_practice_logs_essay_id` (`essay_id`),
  KEY `idx_practice_logs_practiced_at` (`practiced_at`),
  CONSTRAINT `fk_practice_logs_essay_id`
    FOREIGN KEY (`essay_id`) REFERENCES `essays` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Bảng `sentence_scores`: Lưu điểm trung bình theo từng câu
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sentence_scores` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `essay_id` INT(11) UNSIGNED NOT NULL,
  `sentence_index` INT(11) NOT NULL,
  `total_score` INT(11) NOT NULL DEFAULT 0,
  `attempts` INT(11) NOT NULL DEFAULT 0,
  `average_score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_essay_sentence` (`essay_id`, `sentence_index`),
  CONSTRAINT `fk_essay_id`
    FOREIGN KEY (`essay_id`) REFERENCES `essays` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Bảng `migrations`: Theo dõi trạng thái migration của CodeIgniter
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
  `version` BIGINT(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`version`)
SELECT 20260722120000
WHERE NOT EXISTS (SELECT 1 FROM `migrations`);
