-- AuraTours database
-- Import in phpMyAdmin (Import tab), or run:
--   C:\xampp\mysql\bin\mysql.exe -u root < database.sql
-- Safe to run again: it only creates what is missing.

CREATE DATABASE IF NOT EXISTS aura_tours CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aura_tours;

-- Tourists (register.php, tourist form)
CREATE TABLE IF NOT EXISTS tourist (
    g_id        INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    passport    VARCHAR(50)  NOT NULL,
    nationality VARCHAR(100) NOT NULL,
    gender      VARCHAR(20)  NOT NULL,
    language    VARCHAR(50)  NOT NULL,
    address     VARCHAR(255) NOT NULL,
    message     TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tour guides (register.php, guide form)
CREATE TABLE IF NOT EXISTS guide (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    nic         VARCHAR(20)  NOT NULL,
    address     VARCHAR(255) NOT NULL,
    guide_id    VARCHAR(50)  NOT NULL,
    gender      VARCHAR(20)  NOT NULL,
    yoe         VARCHAR(20)  NOT NULL,
    languages   VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Vehicle owners (register.php, vehicle form)
CREATE TABLE IF NOT EXISTS vehicle (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    nic         VARCHAR(20)  NOT NULL,
    license     VARCHAR(50)  NOT NULL,
    vehicleType VARCHAR(50)  NOT NULL,
    regNo       VARCHAR(20)  NOT NULL,
    yoe         VARCHAR(20)  NOT NULL,
    address     VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Visitor reviews (review.php). Shown on home.php only after an admin approves them.
CREATE TABLE IF NOT EXISTS reviews (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    title       VARCHAR(200) NOT NULL,
    review      TEXT NOT NULL,
    image_path  VARCHAR(255) NOT NULL DEFAULT '',
    status      VARCHAR(20)  NOT NULL DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
