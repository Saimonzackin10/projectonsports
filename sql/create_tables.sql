CREATE DATABASE IF NOT EXISTS sports_booking CHARACTER SET utf8mb4;
USE sports_booking;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(150) UNIQUE,
  password_hash VARCHAR(255),
  is_admin TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE venues (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  location VARCHAR(150),
  description TEXT
);

CREATE TABLE slots (
  id INT AUTO_INCREMENT PRIMARY KEY,
  venue_id INT,
  slot_date DATE,
  start_time TIME,
  end_time TIME,
  capacity INT DEFAULT 1,
  FOREIGN KEY(venue_id) REFERENCES venues(id)
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  venue_id INT,
  slot_id INT,
  players_count INT DEFAULT 1,
  status ENUM('booked','cancelled') DEFAULT 'booked',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(user_id) REFERENCES users(id),
  FOREIGN KEY(venue_id) REFERENCES venues(id),
  FOREIGN KEY(slot_id) REFERENCES slots(id)
);
