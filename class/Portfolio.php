<?php
    class Portfolio {
        private $conn;

        public function __construct($db) {
            $this->conn = $db;
        }

        public function getSkillsByCategory() {
            $query = "SELECT MIN(id) AS id, category, name, level FROM skills GROUP BY category, name, level ORDER BY MIN(id) ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $categorized = [];
            foreach ($skills as $skill) {
                $categorized[$skill['category']][] = $skill;
            }
            return $categorized;
        }

        public function getProjects() {
            $query = "SELECT id, year, start_month, title, link, description, image_url, sort_order
                      FROM projects
                      ORDER BY sort_order ASC, id ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($projects as $key => $project) {
                $tagQuery = "SELECT DISTINCT tag FROM project_tags WHERE project_id = ?";
                $tagStmt = $this->conn->prepare($tagQuery);
                $tagStmt->execute([$project['id']]);
                $projects[$key]['tags'] = $tagStmt->fetchAll(PDO::FETCH_COLUMN);
            }
            return $projects;
        }

        public function getPersonalInfo() {
            $stmt = $this->conn->query("SELECT * FROM personal_info WHERE id = 1 LIMIT 1");
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        public function savePersonalInfo(array $data) {
            $query = "INSERT INTO personal_info (id, name, tagline, school, course, photo_url, contact_heading)
                      VALUES (1, :name, :tagline, :school, :course, :photo_url, :contact_heading)
                      ON DUPLICATE KEY UPDATE name = VALUES(name), tagline = VALUES(tagline), school = VALUES(school),
                      course = VALUES(course), photo_url = VALUES(photo_url), contact_heading = VALUES(contact_heading)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':name' => trim($data['name']),
                ':tagline' => trim($data['tagline']),
                ':school' => trim($data['school']),
                ':course' => trim($data['course']),
                ':photo_url' => trim($data['photo_url']),
                ':contact_heading' => trim($data['contact_heading'])
            ]);
        }

        public function getContacts() {
            $stmt = $this->conn->query("SELECT id, name, url, description, sort_order FROM contact_links ORDER BY sort_order ASC, id ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function createContact(array $data) {
            $name = trim((string) ($data['name'] ?? ''));
            if ($name === '') {
                throw new InvalidArgumentException('Contact name is required.');
            }
            $url = $this->sanitizeUrl((string) ($data['url'] ?? ''));
            $description = trim((string) ($data['description'] ?? ''));
            $sortOrder = $this->resolveSortOrder('contact_links', $data['sort_order'] ?? '');
            $stmt = $this->conn->prepare("INSERT INTO contact_links (name, url, description, sort_order) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $url, $description !== '' ? $description : null, $sortOrder]);
        }

        public function updateContact(array $data) {
            $name = trim((string) ($data['name'] ?? ''));
            if ($name === '') {
                throw new InvalidArgumentException('Contact name is required.');
            }
            $url = $this->sanitizeUrl((string) ($data['url'] ?? ''));
            $description = trim((string) ($data['description'] ?? ''));
            $sortOrder = (int) ($data['sort_order'] ?? 0);
            $stmt = $this->conn->prepare("UPDATE contact_links SET name = ?, url = ?, description = ?, sort_order = ? WHERE id = ?");
            $stmt->execute([$name, $url, $description !== '' ? $description : null, $sortOrder, (int) $data['id']]);
        }

        public function deleteContact(int $id) {
            $stmt = $this->conn->prepare("DELETE FROM contact_links WHERE id = ?");
            $stmt->execute([$id]);
        }

        public function moveContact(int $id, string $direction) {
            $this->moveOrderedRecord('contact_links', $id, $direction);
        }

        public function createProject(array $data) {
            $sortOrder = $this->resolveSortOrder('projects', $data['sort_order'] ?? '');
            $stmt = $this->conn->prepare("INSERT INTO projects (year, start_month, title, link, description, image_url, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$data['year'], $data['start_month'], $data['title'], $data['link'] ?: null, $data['description'], $data['image_url'] ?: null, $sortOrder]);
            $this->saveTags((int) $this->conn->lastInsertId(), $data['tags']);
        }

        public function updateProject(array $data) {
            $sortOrder = (int) ($data['sort_order'] ?? 0);
            $stmt = $this->conn->prepare("UPDATE projects SET year = ?, start_month = ?, title = ?, link = ?, description = ?, image_url = ?, sort_order = ? WHERE id = ?");
            $stmt->execute([$data['year'], $data['start_month'], $data['title'], $data['link'] ?: null, $data['description'], $data['image_url'] ?: null, $sortOrder, (int) $data['id']]);
            $this->saveTags((int) $data['id'], $data['tags']);
        }

        public function moveProject(int $id, string $direction) {
            $this->moveOrderedRecord('projects', $id, $direction);
        }

        public function deleteProject(int $id) {
            $stmt = $this->conn->prepare("DELETE FROM projects WHERE id = ?");
            $stmt->execute([$id]);
        }

        public function createSkill(array $data) {
            $stmt = $this->conn->prepare("INSERT INTO skills (category, name, level) VALUES (?, ?, ?)");
            $stmt->execute([$data['category'], $data['name'], max(1, min(10, (int) $data['level']))]);
        }

        public function updateSkill(array $data) {
            $stmt = $this->conn->prepare("UPDATE skills SET category = ?, name = ?, level = ? WHERE id = ?");
            $stmt->execute([$data['category'], $data['name'], max(1, min(10, (int) $data['level'])), (int) $data['id']]);
        }

        public function deleteSkill(int $id) {
            $stmt = $this->conn->prepare("DELETE FROM skills WHERE id = ?");
            $stmt->execute([$id]);
        }

        private function saveTags(int $projectId, string $tags) {
            $delete = $this->conn->prepare("DELETE FROM project_tags WHERE project_id = ?");
            $delete->execute([$projectId]);
            $insert = $this->conn->prepare("INSERT INTO project_tags (project_id, tag) VALUES (?, ?)");
            foreach (array_filter(array_map('trim', explode(',', $tags))) as $tag) {
                $insert->execute([$projectId, $tag]);
            }
        }

        private function resolveSortOrder(string $table, $rawOrder): int {
            if ($rawOrder !== '' && $rawOrder !== null && is_numeric($rawOrder)) {
                return (int) $rawOrder;
            }
            $maxOrder = (int) $this->conn->query("SELECT COALESCE(MAX(sort_order), 0) FROM `$table`")->fetchColumn();
            return $maxOrder + 1;
        }

        private function moveOrderedRecord(string $table, int $id, string $direction): void {
            if (!in_array($table, ['projects', 'contact_links'], true)) {
                throw new InvalidArgumentException('Unsupported table for ordering.');
            }
            $ids = $this->conn->query("SELECT id FROM `$table` ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_COLUMN);
            $ids = array_map('intval', $ids);
            $index = array_search($id, $ids, true);
            if ($index === false) {
                return;
            }
            $targetIndex = $direction === 'up' ? $index - 1 : ($direction === 'down' ? $index + 1 : -1);
            if ($targetIndex < 0 || $targetIndex >= count($ids)) {
                return;
            }
            [$ids[$index], $ids[$targetIndex]] = [$ids[$targetIndex], $ids[$index]];
            $this->conn->beginTransaction();
            try {
                $stmt = $this->conn->prepare("UPDATE `$table` SET sort_order = ? WHERE id = ?");
                foreach ($ids as $position => $recordId) {
                    $stmt->execute([$position + 1, $recordId]);
                }
                $this->conn->commit();
            } catch (Throwable $exception) {
                if ($this->conn->inTransaction()) {
                    $this->conn->rollBack();
                }
                throw $exception;
            }
        }

        private function sanitizeUrl(string $url): string {
            $trimmed = trim($url);
            if ($trimmed === '') {
                return '';
            }
            if (preg_match('/^\s*(javascript|data|vbscript):/i', $trimmed)) {
                throw new InvalidArgumentException('Invalid URL scheme.');
            }
            return $trimmed;
        }
    }
?>