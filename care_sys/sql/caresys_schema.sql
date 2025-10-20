-- caresys_schema.sql
CREATE DATABASE IF NOT EXISTS caresys CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE caresys;

-- Admins table
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Elderly
CREATE TABLE elders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  dob DATE,
  gender ENUM('Male','Female','Other'),
  address TEXT,
  contact_phone VARCHAR(30),
  medical_notes TEXT,
  photo VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Caregivers
CREATE TABLE caregivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  phone VARCHAR(30),
  email VARCHAR(150),
  license_number VARCHAR(100),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments / Visits
CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  elder_id INT NOT NULL,
  caregiver_id INT DEFAULT NULL,
  appointment_datetime DATETIME NOT NULL,
  purpose VARCHAR(255),
  status ENUM('Scheduled','Completed','Cancelled') DEFAULT 'Scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (elder_id) REFERENCES elders(id) ON DELETE CASCADE,
  FOREIGN KEY (caregiver_id) REFERENCES caregivers(id) ON DELETE SET NULL
);


-- Medications (simple)
CREATE TABLE medications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  elder_id INT,
  name VARCHAR(150),
  dose VARCHAR(100),
  schedule VARCHAR(150),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (elder_id) REFERENCES elders(id) ON DELETE CASCADE
);

-- Announcements
CREATE TABLE announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200),
  body TEXT,
  visible_to ENUM('All','Caregivers','Elders') DEFAULT 'All',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
