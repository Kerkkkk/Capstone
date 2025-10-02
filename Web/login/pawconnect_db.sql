ALTER TABLE pets ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
-- Create the database
CREATE DATABASE IF NOT EXISTS pawconnect_db;

-- Use the database
USE pawconnect_db;

-- Drop existing tables if needed (optional)
DROP TABLE IF EXISTS quiz_scores;
DROP TABLE IF EXISTS pets;
DROP TABLE IF EXISTS reports;

-- Table: quiz_scores
CREATE TABLE quiz_scores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  score INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: pets
CREATE TABLE pets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type ENUM('Dog', 'Cat', 'Other') DEFAULT 'Other',
  breed VARCHAR(100),
  age INT,
  gender ENUM('Male', 'Female') DEFAULT 'Male',
  location VARCHAR(100),
  description TEXT,
  status ENUM('Available', 'Adopted', 'Pending') DEFAULT 'Available',
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: reports
CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reporter_name VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  image_path VARCHAR(255),
  report_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    commenter_name VARCHAR(100),
    comment_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
);
ALTER TABLE reports CHANGE report_date created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
