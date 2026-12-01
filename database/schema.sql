-- ==========================================
-- BRIDAL MAKEUP BOOKING SYSTEM
-- File: schema.sql
-- Database: bridal_beauty
-- ==========================================

CREATE DATABASE IF NOT EXISTS bridal_beauty
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE bridal_beauty;

-- 1. USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    user_id INT(11) NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('bride', 'artist', 'admin')
        NOT NULL DEFAULT 'bride',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- 2. ARTISTS TABLE
CREATE TABLE IF NOT EXISTS artists (
    artist_id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    business_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    location VARCHAR(100) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    PRIMARY KEY (artist_id),
    UNIQUE KEY user_id (user_id),
    CONSTRAINT artists_ibfk_1
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- 3. SERVICES TABLE
CREATE TABLE IF NOT EXISTS services (
    service_id INT(11) NOT NULL AUTO_INCREMENT,
    artist_id INT(11) NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (service_id),
    KEY artist_id (artist_id),
    CONSTRAINT services_ibfk_1
        FOREIGN KEY (artist_id)
        REFERENCES artists(artist_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- 4. BOOKINGS TABLE
CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    artist_id INT(11) NOT NULL,
    service_id INT(11) NOT NULL,
    booking_date DATE NOT NULL,
    booking_status ENUM('pending', 'confirmed', 'cancelled')
        DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (booking_id),
    KEY user_id (user_id),
    KEY artist_id (artist_id),
    KEY service_id (service_id),
    CONSTRAINT bookings_ibfk_1
        FOREIGN KEY (user_id)
        REFERENCES users(user_id),
    CONSTRAINT bookings_ibfk_2
        FOREIGN KEY (artist_id)
        REFERENCES artists(artist_id),
    CONSTRAINT bookings_ibfk_3
        FOREIGN KEY (service_id)
        REFERENCES services(service_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;