CREATE DATABASE IF NOT EXISTS petcare_php;
USE petcare_php;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200),
  email VARCHAR(255) UNIQUE,
  role VARCHAR(20),
  otp VARCHAR(10),
  otp_expiry DATETIME,
  phone VARCHAR(50),
  address TEXT,
  clinic_name VARCHAR(255),
  specialization VARCHAR(255),
  clinic_address TEXT,
  photo VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
