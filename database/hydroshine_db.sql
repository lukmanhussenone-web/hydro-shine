-- =========================================
-- HYDRO SHINE
-- Database Structure
-- Project Alpha 2.44
-- =========================================


-- Create Database

CREATE DATABASE IF NOT EXISTS hydroshine_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;


-- Select Database

USE hydroshine_db;


-- =========================================
-- BOOKINGS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS bookings (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    customer_name VARCHAR(150) NOT NULL,

    phone VARCHAR(30) NOT NULL,

    email VARCHAR(150) DEFAULT NULL,

    vehicle VARCHAR(150) NOT NULL,

    package VARCHAR(100) NOT NULL,

    booking_date DATE NOT NULL,

    booking_time TIME NOT NULL,

    notes TEXT DEFAULT NULL,

    status ENUM(
        'pending',
        'confirmed',
        'completed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_booking_date (booking_date),

    INDEX idx_booking_status (status),

    INDEX idx_customer_phone (phone)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================================
-- END OF DATABASE
-- =========================================