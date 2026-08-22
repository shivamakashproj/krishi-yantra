-- =========================================================
-- Krishi Yantra - Database Schema
-- Fresh database structure only
-- No user/equipment/rental data included
-- =========================================================

CREATE DATABASE IF NOT EXISTS krishi_yantra
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE krishi_yantra;

-- =========================================================
-- USERS
-- =========================================================

CREATE TABLE users (
    user_id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',

    PRIMARY KEY (user_id),
    UNIQUE KEY unique_email (email)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;


-- =========================================================
-- EQUIPMENT
-- =========================================================

CREATE TABLE equipment (
    equipment_id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    rent_per_day INT NOT NULL,
    location TEXT DEFAULT NULL,
    owner_id INT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,

    PRIMARY KEY (equipment_id),
    KEY idx_equipment_owner (owner_id),

    CONSTRAINT fk_equipment_owner
        FOREIGN KEY (owner_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT chk_rent_per_day
        CHECK (rent_per_day > 0)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;


-- =========================================================
-- RENTAL
-- =========================================================

CREATE TABLE rental (
    rental_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    equipment_id INT NOT NULL,
    days INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    rental_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (rental_id),
    KEY idx_rental_user (user_id),
    KEY idx_rental_equipment (equipment_id),

    CONSTRAINT fk_rental_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_rental_equipment
        FOREIGN KEY (equipment_id)
        REFERENCES equipment(equipment_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT chk_rental_days
        CHECK (days > 0)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;


-- =========================================================
-- PAYMENT
-- =========================================================

CREATE TABLE payment (
    payment_id INT NOT NULL AUTO_INCREMENT,
    rental_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    payment_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (payment_id),
    KEY idx_payment_rental (rental_id),

    CONSTRAINT fk_payment_rental
        FOREIGN KEY (rental_id)
        REFERENCES rental(rental_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;


-- =========================================================
-- ACTIVE RENTALS VIEW
-- =========================================================

CREATE VIEW vw_active_rentals AS
SELECT
    r.rental_id,
    r.user_id,
    r.equipment_id,
    r.days,
    r.total_amount,
    r.rental_date,

    u.name AS user_name,
    u.email AS user_email,

    e.name AS equipment_name,
    e.type AS equipment_type,
    e.location AS equipment_location

FROM rental AS r

JOIN users AS u
    ON r.user_id = u.user_id

JOIN equipment AS e
    ON r.equipment_id = e.equipment_id;


-- =========================================================
-- END OF SCHEMA
-- =========================================================