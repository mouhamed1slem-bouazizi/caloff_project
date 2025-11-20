CREATE DATABASE IF NOT EXISTS calloff_games CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calloff_games;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) DEFAULT 0,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  severity ENUM('normal','high') DEFAULT 'normal',
  created_at DATETIME NOT NULL,
  INDEX(user_id)
);

CREATE TABLE IF NOT EXISTS newsletter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
);

INSERT INTO blog_posts (title, description, image, created_at) VALUES
('Balancing Play And Wellbeing','Strategies to manage screen time and social play.','/images/sample1.svg', NOW()),
('Understanding Game Ratings','A quick guide to ESRB and PEGI for families.','/images/sample2.svg', NOW()),
('AI Coach: Smarter Habits','How AI can nudge healthier gaming routines.','/images/sample3.svg', NOW());

INSERT INTO users (email, password, created_at) VALUES
('demo@calloff.games', '$2y$10$CwTycUXWue0Thq9StjUM0uJ8W0pZQZQYqQdWZPjXrQwE3rZWuQ5G2', NOW());

INSERT INTO users (email, password, is_admin, created_at) VALUES
('admin@calloff.games', '$2y$10$y6kOafH5d7r0jQkYlJ3Vhe9jV6F3wVjPfiYhH4nJmnJu1hYjJt1zS', 1, NOW());

INSERT INTO notifications (user_id, title, message, severity, created_at) VALUES
(1,'New Patch Available','Update improves stability and balance.','normal', NOW()),
(1,'Account Security Alert','Unusual sign-in attempt detected.','high', NOW()),
(1,'Weekly Wellness Tips','Short breaks boost performance and focus.','normal', NOW()),
(1,'Parental Controls','Configure age ratings for safer play.','high', NOW());

CREATE TABLE IF NOT EXISTS user_gaming_profile (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  hours_per_day VARCHAR(50) NOT NULL,
  gaming_stop_time VARCHAR(50) NOT NULL,
  lose_track VARCHAR(50) NOT NULL,
  breaks VARCHAR(50) NOT NULL,
  health_issues TEXT NOT NULL,
  stress_reliance VARCHAR(10) NOT NULL,
  emotional_state VARCHAR(50) NOT NULL,
  classification VARCHAR(50) NOT NULL,
  created_at DATETIME NOT NULL,
  INDEX(user_id)
);

CREATE TABLE IF NOT EXISTS user_checklist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  item_name VARCHAR(255),
  status TINYINT(1),
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id), INDEX(item_name)
);

CREATE TABLE IF NOT EXISTS user_timer (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  timer_value INT,
  last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id)
);