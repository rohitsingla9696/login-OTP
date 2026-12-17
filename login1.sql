
CREATE DATABASE IF NOT EXISTS otp_login;

USE otp_login;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME DEFAULT NULL
);

CREATE TABLE otp_verifications (
    email VARCHAR(100) PRIMARY KEY,
    otp_hash VARCHAR(64) NOT NULL,
    otp_expiry DATETIME NOT NULL,
    otp_attempts INT DEFAULT 0,
    last_sent DATETIME NOT NULL
);
