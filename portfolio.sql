CREATE DATABASE IF NOT EXISTS neithan_portfolio;
USE neithan_portfolio;

-- Table for Skills
CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL, -- e.g., 'Languages', 'Backend & DB', 'Frontend', 'Core Stats'
    name VARCHAR(50) NOT NULL,
    level INT NOT NULL -- 1 to 10
);

-- Table for Projects
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year VARCHAR(4) NOT NULL,
    start_month VARCHAR(20) NOT NULL,
    title VARCHAR(100) NOT NULL,
    link VARCHAR(255),
    description TEXT NOT NULL,
    image_url VARCHAR(255),
    sort_order INT NOT NULL DEFAULT 0
);

-- Table for Project Tech Stack (Tags)
CREATE TABLE project_tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    tag VARCHAR(50) NOT NULL,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Single editable profile record
CREATE TABLE personal_info (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    tagline TEXT NOT NULL,
    school VARCHAR(150) NOT NULL,
    course VARCHAR(150) NOT NULL,
    photo_url VARCHAR(255) NOT NULL,
    contact_heading VARCHAR(150) NOT NULL
);

INSERT INTO personal_info (id, name, tagline, school, course, photo_url, contact_heading) VALUES
(1, 'Neithan Deniel B. Gula', 'I build the engines that make the web run and the games play.',
 'Western Mindanao State University', 'College of Computing Studies', 'images/me.jpg', 'Let''s build something.');

-- Dynamic Contact Links
CREATE TABLE contact_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO contact_links (name, url, description, sort_order) VALUES
('Email', 'mailto:hello@example.com', 'hello@example.com', 1);

-- Insert Skills Data
INSERT INTO skills (category, name, level) VALUES
('Languages', 'C++', 8), ('Languages', 'Python', 7), ('Languages', 'PHP', 6),
('Backend & DB', 'Node.js', 4), ('Backend & DB', 'MySQL', 5), ('Backend & DB', 'Express', 4),
('Frontend', 'HTML / CSS', 5), ('Frontend', 'Tailwind', 4), ('Frontend', 'EJS Templates', 5),
('Core Stats', 'Backend Logic', 8), ('Core Stats', 'UI Designing', 7), ('Core Stats', 'Problem Solving', 8);

-- Insert Projects Data
INSERT INTO projects (year, start_month, title, link, description, image_url, sort_order) VALUES
('2025', 'April', 'Pokedex', 'https://pokedexnitan.netlify.app/', 'Simple UI/UX 1st year web dev API usage of Pokemon using HTML/CSS/JS.', '/images/pokedex.png', 1),
('2025', 'Dec', 'RoBai (Robot Buddy)', NULL, 'A game concept focusing on customization and social interaction. Players utilize a "Scrap Yard" mechanic to find parts and build unique robots. Features include collaborative photo modes and social lobbies.', NULL, 2),
('2026', 'Jan', 'Student Clearance System', NULL, 'A full-stack web application designed for the College of Computing Studies. Streamlines the semester clearance process by digitizing signatures and database management for student records.', NULL, 3);

-- Insert Project Tags
INSERT INTO project_tags (project_id, tag) VALUES
(1, 'HTML'), (1, 'CSS'), (1, 'JavaScript'), (1, 'API'),
(2, 'Kotlin'), (2, 'XML'), (2, 'MySQL'),
(3, 'PHP'), (3, 'MySQL'), (3, 'HTML/CSS');