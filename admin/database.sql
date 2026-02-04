-- MOFOSA Admin Dashboard Database Schema
-- Run this SQL in your MySQL/phpMyAdmin to create the database tables

CREATE DATABASE IF NOT EXISTS mofosa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mofosa_db;

-- Gallery Images Table
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    title VARCHAR(255),
    description TEXT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_display_order (display_order),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bus Companies Table
CREATE TABLE IF NOT EXISTS bus_companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    logo_filename VARCHAR(255),
    booking_url VARCHAR(500) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_is_active (is_active),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Blog/Newsletter Posts Table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    excerpt TEXT,
    content LONGTEXT NOT NULL,
    featured_image VARCHAR(255),
    author VARCHAR(100) DEFAULT 'MOFOSA Admin',
    published_at DATETIME,
    is_published BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_is_published (is_published),
    INDEX idx_published_at (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Advertisements Table
CREATE TABLE IF NOT EXISTS advertisements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    image_filename VARCHAR(255),
    link_url VARCHAR(500),
    position ENUM('header', 'sidebar', 'footer', 'banner') DEFAULT 'banner',
    display_order INT DEFAULT 0,
    start_date DATE,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    clicks INT DEFAULT 0,
    impressions INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_position (position),
    INDEX idx_is_active (is_active),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default bus companies (from your existing data)
INSERT INTO bus_companies (name, slug, logo_filename, booking_url, display_order, is_active) VALUES
('Janam Express', 'janam-express', 'janam logo.png', 'https://www.janamexpress.co.ke', 1, TRUE),
('Buscar', 'buscar', 'buscar logo.png', 'https://bus-car.co.ke/', 2, TRUE),
('Coast Bus', 'coast-bus', 'coast bus logo.png', 'https://coastbus.co.ke/', 3, TRUE),
('Dataliner', 'dataliner', 'dataliner.png', 'https://www.dataliner.co.ke/', 4, TRUE),
('Dreamline', 'dreamline', 'dreamline.png', 'https://www.dreamline.co.ke/', 5, TRUE),
('Easy Coach', 'easy-coach', 'easy coach.png', 'https://easycoachkenya.com/', 6, TRUE),
('Ena Coach', 'ena-coach', 'ena coach.png', 'https://www.enacoach.co.ke/', 7, TRUE),
('Greenline', 'greenline', 'greenline.png', 'https://greenlinesafaris.com/', 8, TRUE),
('Guardian', 'guardian', 'guardian angel.png', 'https://theguardian.co.ke/', 9, TRUE),
('Kidia One Express', 'kiia-one', 'kidia one express.png', 'https://kidiaoneexpress.com/', 10, TRUE),
('Mash POA', 'mash-poa', 'mash poa.png', 'https://mashpoa.com/', 11, TRUE),
('Mombasa Raha', 'mombasa-raha', 'mombasa raha.png', 'https://mombasarahabooking.co.ke/', 12, TRUE),
('Moyale Liner', 'moyale-liner', 'moyale liner.png', 'http://moyaleliner.co.ke/', 13, TRUE),
('Nyamira Express', 'nyamira-express', 'nyamira.png', 'https://nyamiraexpress.com/', 14, TRUE),
('Randa Coach', 'randa-coach', 'randa coach.png', 'https://www.randacoach.com/', 15, TRUE),
('Royal Liner', 'royal-liner', 'royal liner.png', 'http://royalliner.co.ke/', 16, TRUE),
('Tahmeed Coach', 'tahmeed-coach', 'tahmeed.png', 'https://www.tahmeedexpress.com/', 17, TRUE),
('Tawakal Coach', 'tawakal-coach', 'tawakal.png', 'https://tawakalcoaches.co.ke/', 18, TRUE)
ON DUPLICATE KEY UPDATE name=VALUES(name);

