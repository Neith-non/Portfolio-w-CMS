-- Select your target database in phpMyAdmin before importing
-- (e.g. `neithan_portfolio` locally or `if0_43016812_neithan_portfolio` on InfinityFree).

-- 1. Add sort_order to existing projects table
-- (Skip this statement if sort_order was already added automatically by database.php)
ALTER TABLE projects
    ADD COLUMN sort_order INT NOT NULL DEFAULT 0;

-- 2. Initialize project order for existing rows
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

-- 3. Create table for dynamic contact links
CREATE TABLE IF NOT EXISTS contact_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Move existing contact and URL links from personal_info into contact_links
INSERT INTO contact_links (name, url, description, sort_order)
SELECT name, url, description, sort_order
FROM (
    SELECT 'Email' AS name, CONCAT('mailto:', TRIM(email)) AS url, NULLIF(TRIM(email), '') AS description, 1 AS sort_order
    FROM personal_info WHERE id = 1 AND TRIM(email) <> ''
    UNION ALL
    SELECT 'Phone', CONCAT('tel:', TRIM(phone)), NULLIF(TRIM(phone), ''), 2
    FROM personal_info WHERE id = 1 AND TRIM(phone) <> ''
    UNION ALL
    SELECT 'GitHub', TRIM(github_url), NULL, 3
    FROM personal_info WHERE id = 1 AND TRIM(github_url) <> ''
    UNION ALL
    SELECT 'LinkedIn', TRIM(linkedin_url), NULL, 4
    FROM personal_info WHERE id = 1 AND TRIM(linkedin_url) <> ''
    UNION ALL
    SELECT 'Facebook', TRIM(facebook_url), NULL, 5
    FROM personal_info WHERE id = 1 AND TRIM(facebook_url) <> ''
    UNION ALL
    SELECT 'Instagram', TRIM(instagram_url), NULL, 6
    FROM personal_info WHERE id = 1 AND TRIM(instagram_url) <> ''
) AS migrated
WHERE NOT EXISTS (SELECT 1 FROM contact_links LIMIT 1);

-- 5. Remove contact/URL link columns from personal_info after moving them
ALTER TABLE personal_info
    DROP COLUMN email,
    DROP COLUMN phone,
    DROP COLUMN github_url,
    DROP COLUMN linkedin_url,
    DROP COLUMN facebook_url,
    DROP COLUMN instagram_url;
