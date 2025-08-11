CREATE DATABASE IF NOT EXISTS sports_invite CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sports_invite;

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  sport VARCHAR(100) NOT NULL,
  description TEXT,
  venue VARCHAR(255),
  event_date DATETIME NOT NULL,
  max_players INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rsvps (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  contact VARCHAR(150),
  status ENUM('Yes','No','Maybe') DEFAULT 'Maybe',
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);
