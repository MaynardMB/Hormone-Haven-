-- setup.sql
--
-- Run ONLY this CREATE TABLE statement in phpMyAdmin (SQL tab), inside your
-- "if0_42202365_itschool" database. This adds a NEW table called "users"
-- that register.php / login.php expect. It will NOT touch or affect your
-- existing "admin" table.

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
