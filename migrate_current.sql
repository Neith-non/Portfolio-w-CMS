-- Idempotent migration for the current portfolio changes.
-- Works on both fresh/older databases and already-migrated databases
-- (such as `if0_43016812_neithan_portfolio` on InfinityFree).
-- Select your target database in phpMyAdmin before importing.

-- 1. Add `sort_order` to `projects` if it does not exist yet
SET @has_sort_order := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'projects'
      AND COLUMN_NAME = 'sort_order'
);
SET @sql := IF(
    @has_sort_order = 0,
    'ALTER TABLE `projects` ADD COLUMN `sort_order` INT NOT NULL DEFAULT 0',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2. Initialize `sort_order` only for projects that still have `sort_order = 0`
UPDATE projects p
JOIN (
    SELECT
        id,
        ROW_NUMBER() OVER (
            ORDER BY CAST(year AS UNSIGNED) ASC,
            CASE LOWER(start_month)
                WHEN 'january' THEN 1 WHEN 'jan' THEN 1
                WHEN 'february' THEN 2 WHEN 'feb' THEN 2
                WHEN 'march' THEN 3 WHEN 'mar' THEN 3
                WHEN 'april' THEN 4 WHEN 'apr' THEN 4
                WHEN 'may' THEN 5
                WHEN 'june' THEN 6 WHEN 'jun' THEN 6
                WHEN 'july' THEN 7 WHEN 'jul' THEN 7
                WHEN 'august' THEN 8 WHEN 'aug' THEN 8
                WHEN 'september' THEN 9 WHEN 'sep' THEN 9
                WHEN 'october' THEN 10 WHEN 'oct' THEN 10
                WHEN 'november' THEN 11 WHEN 'nov' THEN 11
                WHEN 'december' THEN 12 WHEN 'dec' THEN 12
                ELSE 13
            END ASC,
            id ASC
        ) AS new_order
    FROM projects
) ordered ON ordered.id = p.id
SET p.sort_order = ordered.new_order
WHERE p.sort_order = 0;

-- 3. Ensure `contact_links` exists and uses `utf8mb4_general_ci`
CREATE TABLE IF NOT EXISTS contact_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE contact_links
    CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- 4. Move legacy contact/URL links from `personal_info` to `contact_links`
--    (only if `contact_links` is currently empty and the legacy columns still exist)
SET @seed_contacts := (SELECT COUNT(*) = 0 FROM contact_links);

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'email');
SET @sql := IF(@seed_contacts = 1 AND @has_col > 0,
    'INSERT INTO `contact_links` (`name`, `url`, `description`, `sort_order`) SELECT ''Email'', CONCAT(''mailto:'', TRIM(`email`)), NULLIF(TRIM(`email`), ''''), 1 FROM `personal_info` WHERE `id` = 1 AND TRIM(`email`) <> ''''',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'phone');
SET @sql := IF(@seed_contacts = 1 AND @has_col > 0,
    'INSERT INTO `contact_links` (`name`, `url`, `description`, `sort_order`) SELECT ''Phone'', CONCAT(''tel:'', TRIM(`phone`)), NULLIF(TRIM(`phone`), ''''), 2 FROM `personal_info` WHERE `id` = 1 AND TRIM(`phone`) <> ''''',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'github_url');
SET @sql := IF(@seed_contacts = 1 AND @has_col > 0,
    'INSERT INTO `contact_links` (`name`, `url`, `description`, `sort_order`) SELECT ''GitHub'', TRIM(`github_url`), NULL, 3 FROM `personal_info` WHERE `id` = 1 AND TRIM(`github_url`) <> ''''',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'linkedin_url');
SET @sql := IF(@seed_contacts = 1 AND @has_col > 0,
    'INSERT INTO `contact_links` (`name`, `url`, `description`, `sort_order`) SELECT ''LinkedIn'', TRIM(`linkedin_url`), NULL, 4 FROM `personal_info` WHERE `id` = 1 AND TRIM(`linkedin_url`) <> ''''',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'facebook_url');
SET @sql := IF(@seed_contacts = 1 AND @has_col > 0,
    'INSERT INTO `contact_links` (`name`, `url`, `description`, `sort_order`) SELECT ''Facebook'', TRIM(`facebook_url`), NULL, 5 FROM `personal_info` WHERE `id` = 1 AND TRIM(`facebook_url`) <> ''''',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'instagram_url');
SET @sql := IF(@seed_contacts = 1 AND @has_col > 0,
    'INSERT INTO `contact_links` (`name`, `url`, `description`, `sort_order`) SELECT ''Instagram'', TRIM(`instagram_url`), NULL, 6 FROM `personal_info` WHERE `id` = 1 AND TRIM(`instagram_url`) <> ''''',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 5. Safely drop legacy contact/URL columns from `personal_info` if they still exist
SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'email');
SET @sql := IF(@has_col > 0, 'ALTER TABLE `personal_info` DROP COLUMN `email`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'phone');
SET @sql := IF(@has_col > 0, 'ALTER TABLE `personal_info` DROP COLUMN `phone`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'github_url');
SET @sql := IF(@has_col > 0, 'ALTER TABLE `personal_info` DROP COLUMN `github_url`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'linkedin_url');
SET @sql := IF(@has_col > 0, 'ALTER TABLE `personal_info` DROP COLUMN `linkedin_url`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'facebook_url');
SET @sql := IF(@has_col > 0, 'ALTER TABLE `personal_info` DROP COLUMN `facebook_url`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'personal_info' AND COLUMN_NAME = 'instagram_url');
SET @sql := IF(@has_col > 0, 'ALTER TABLE `personal_info` DROP COLUMN `instagram_url`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
