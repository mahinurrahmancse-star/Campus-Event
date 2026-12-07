-- Campus Events: database setup
-- Import this file in phpMyAdmin (Import tab) or paste it in the SQL tab.

CREATE DATABASE IF NOT EXISTS campus_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_events;

CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) NOT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS events (
  event_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  category VARCHAR(50) NOT NULL,
  venue VARCHAR(100) NOT NULL,
  event_date DATE NOT NULL,
  event_time TIME NOT NULL,
  capacity INT NOT NULL DEFAULT 50,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
  reg_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  event_id INT NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_reg (user_id, event_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE
);

-- Sample events
INSERT INTO events (title, description, category, venue, event_date, event_time, capacity) VALUES
('Intra-University Hackathon', '24-hour coding competition for all departments.', 'Technical', 'Auditorium', '2026-12-20', '09:00:00', 100),
('Career Fair 2026', 'Meet top employers and submit your CV.', 'Career', 'Main Hall', '2026-12-22', '10:00:00', 200),
('Cultural Night', 'Music, dance and drama performances.', 'Cultural', 'Open Stage', '2026-12-28', '18:00:00', 150),
('Web Development Workshop', 'Hands-on session on modern web tools.', 'Workshop', 'Lab 301', '2026-12-18', '14:00:00', 40);

-- Demo admin account (Student ID: ADMIN001, Password: admin123)
INSERT INTO users (student_id, full_name, email, password, role) VALUES
('ADMIN001', 'Event Admin', 'admin@ulab.edu.bd', '$2b$10$SEzt.7ABgue2vvShJmWAh.cJ1XKkhn9gklS1gmBOZD1I/RRfGkoCq', 'admin');
