CREATE DATABASE IF NOT EXISTS vehicle_rental_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vehicle_rental_db;

CREATE TABLE IF NOT EXISTS rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(25) NOT NULL,
    rental_start DATE NOT NULL,
    return_date DATE NOT NULL
) ENGINE=InnoDB;

INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date) VALUES
    ('CETC Media Coverage Team', 'CSU-2026', '2026-12-12', '2026-12-15'),
    ('Arnold Kenn II D. Fernandez', 'MDV-4920', '2026-12-18', '2026-12-20');
