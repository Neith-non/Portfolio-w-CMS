<?php
class Database {
    private $host = "localhost";
    private $db_name = "neithan_portfolio";
    private $username = "root";
    private $password = ""; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("CREATE TABLE IF NOT EXISTS personal_info (
                id INT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                tagline TEXT NOT NULL,
                school VARCHAR(150) NOT NULL,
                course VARCHAR(150) NOT NULL,
                photo_url VARCHAR(255) NOT NULL,
                contact_heading VARCHAR(150) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
            $this->conn->exec("INSERT IGNORE INTO personal_info
                (id, name, tagline, school, course, photo_url, contact_heading)
                VALUES (1, 'Neithan Deniel B. Gula',
                'I build the engines that make the web run and the games play.',
                'Western Mindanao State University', 'College of Computing Studies',
                'images/me.jpg', 'Let''s build something.')");
            $this->conn->exec("CREATE TABLE IF NOT EXISTS projects (
                id INT AUTO_INCREMENT PRIMARY KEY,
                year VARCHAR(4) NOT NULL,
                start_month VARCHAR(20) NOT NULL,
                title VARCHAR(100) NOT NULL,
                link VARCHAR(255),
                description TEXT NOT NULL,
                image_url VARCHAR(255),
                sort_order INT NOT NULL DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
            $sortOrderCheck = $this->conn->query("SHOW COLUMNS FROM projects LIKE 'sort_order'");
            if (!$sortOrderCheck->fetch()) {
                $this->conn->exec("ALTER TABLE projects ADD COLUMN sort_order INT NOT NULL DEFAULT 0");
                $existingProjects = $this->conn->query("SELECT id FROM projects ORDER BY CAST(year AS UNSIGNED) ASC, CASE LOWER(start_month)
                    WHEN 'january' THEN 1 WHEN 'jan' THEN 1 WHEN 'february' THEN 2 WHEN 'feb' THEN 2
                    WHEN 'march' THEN 3 WHEN 'mar' THEN 3 WHEN 'april' THEN 4 WHEN 'apr' THEN 4
                    WHEN 'may' THEN 5 WHEN 'june' THEN 6 WHEN 'jun' THEN 6
                    WHEN 'july' THEN 7 WHEN 'jul' THEN 7 WHEN 'august' THEN 8 WHEN 'aug' THEN 8
                    WHEN 'september' THEN 9 WHEN 'sep' THEN 9 WHEN 'october' THEN 10 WHEN 'oct' THEN 10
                    WHEN 'november' THEN 11 WHEN 'nov' THEN 11 WHEN 'december' THEN 12 WHEN 'dec' THEN 12
                    ELSE 13 END ASC, id ASC")->fetchAll(PDO::FETCH_COLUMN);
                $updateOrder = $this->conn->prepare("UPDATE projects SET sort_order = ? WHERE id = ?");
                foreach ($existingProjects as $index => $projectId) {
                    $updateOrder->execute([$index + 1, $projectId]);
                }
            }
            $this->conn->exec("CREATE TABLE IF NOT EXISTS contact_links (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                url VARCHAR(255) NOT NULL DEFAULT '',
                description TEXT NULL,
                sort_order INT NOT NULL DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
            $legacyColumns = ['email', 'phone', 'github_url', 'linkedin_url', 'facebook_url', 'instagram_url'];
            $personalColumns = $this->conn->query("SHOW COLUMNS FROM personal_info")->fetchAll(PDO::FETCH_COLUMN);
            $presentLegacy = array_values(array_intersect($legacyColumns, $personalColumns));
            if ($presentLegacy) {
                $contactCount = (int) $this->conn->query("SELECT COUNT(*) FROM contact_links")->fetchColumn();
                if ($contactCount === 0) {
                    $selectSql = implode(', ', array_map(static fn ($col) => "`$col`", $presentLegacy));
                    $personalRow = $this->conn->query("SELECT $selectSql FROM personal_info WHERE id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
                    if ($personalRow) {
                        $seedContacts = [];
                        if (!empty($personalRow['email'])) {
                            $seedContacts[] = ['Email', 'mailto:' . trim($personalRow['email']), trim($personalRow['email'])];
                        }
                        if (!empty($personalRow['phone'])) {
                            $tel = preg_replace('/[^\d+]/', '', $personalRow['phone']);
                            $seedContacts[] = ['Phone', $tel ? 'tel:' . $tel : '', trim($personalRow['phone'])];
                        }
                        foreach (['github_url' => 'GitHub', 'linkedin_url' => 'LinkedIn', 'facebook_url' => 'Facebook', 'instagram_url' => 'Instagram'] as $col => $label) {
                            if (!empty($personalRow[$col])) {
                                $seedContacts[] = [$label, trim($personalRow[$col]), ''];
                            }
                        }
                        $insertContact = $this->conn->prepare("INSERT INTO contact_links (name, url, description, sort_order) VALUES (?, ?, ?, ?)");
                        foreach ($seedContacts as $index => $contact) {
                            $insertContact->execute([$contact[0], $contact[1], $contact[2] !== '' ? $contact[2] : null, $index + 1]);
                        }
                    }
                }
                $dropSql = implode(', ', array_map(static fn ($col) => "DROP COLUMN `$col`", $presentLegacy));
                $this->conn->exec("ALTER TABLE personal_info $dropSql");
            }
        } catch (PDOException $exception) {
            die("Database connection error: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
?>
