-- Database Schema for Ibrahim Portfolio
CREATE DATABASE IF NOT EXISTS ibrahim_db;
USE ibrahim_db;

-- Admin Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Site Settings (for making index.php dynamic)
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT
);

-- Blog Posts
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    category VARCHAR(50),
    content TEXT NOT NULL,
    excerpt TEXT,
    author VARCHAR(100) DEFAULT 'Ibrahim Ngugi Gatimu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Work/Portfolio Items
CREATE TABLE IF NOT EXISTS work_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(50),
    description TEXT,
    link VARCHAR(500),
    icon VARCHAR(50) DEFAULT 'briefcase',
    sort_order INT DEFAULT 0
);

-- Testimonials (social proof)
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    role VARCHAR(180),
    quote TEXT NOT NULL,
    avatar VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact form submissions
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL,
    intent VARCHAR(60),
    message TEXT NOT NULL,
    ip VARCHAR(45),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin (Password: admin123)
-- In a real scenario, use password_hash() in PHP to generate this.
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert Initial Settings
INSERT INTO settings (setting_key, setting_value) VALUES 
('hero_title', 'Ibrahim Ngugi Gatimu'),
('hero_subtitle', 'Transforming Africa through values-based leadership, youth empowerment, and entrepreneurial excellence.'),
('hero_badge', 'Visionary Leader & Author'),
('about_title', 'A Legacy of Principled Leadership'),
('about_p1', 'Ibrahim Ngugi Gatimu is a catalyst for transformative change across East Africa...'),
('about_p2', 'As the CEO of SoW!SE AFRICA, Ibrahim pioneers frameworks that empower the next generation...'),
('contact_email', 'info@sowiseafrica.org'),
('contact_location', 'Kigali, Rwanda'),
('contact_web', 'sowiseafrica.org'),
('footer_text', 'Transforming Africa through values-based leadership, youth empowerment, and entrepreneurial excellence.');
