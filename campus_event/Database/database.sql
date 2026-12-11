
CREATE DATABASE IF NOT EXISTS campus_event_db;
USE campus_event_db;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events Table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(150) NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
);

-- Registrations Table
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    event_id INT NOT NULL,
    attendance ENUM('Not Marked', 'Present', 'Absent')
        DEFAULT 'Not Marked',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE(student_id, event_id),

    FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE CASCADE
);
