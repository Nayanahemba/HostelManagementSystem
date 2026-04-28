-- Create database
CREATE DATABASE IF NOT EXISTS hostel_db;
USE hostel_db;

-- =========================
-- STUDENT TABLE
-- =========================

CREATE TABLE student_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(10),
    roll_number VARCHAR(50) UNIQUE,
    course VARCHAR(100),
    year VARCHAR(20),
    address TEXT,
    guardian_name VARCHAR(100),
    guardian_phone VARCHAR(10),
    is_active TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- ROOM TABLE
-- =========================
CREATE TABLE IF NOT EXISTS room_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(20) NOT NULL UNIQUE,
    room_type ENUM('Single','Double','Triple') NOT NULL,
    floor INT NOT NULL DEFAULT 1,
    capacity INT NOT NULL DEFAULT 1,
    price_month DECIMAL(10,2) NOT NULL,
    amenities TEXT DEFAULT NULL,
    status ENUM('Available','Occupied','Maintenance') DEFAULT 'Available',
    description TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================
-- BOOKING TABLE
-- =========================
CREATE TABLE IF NOT EXISTS booking_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE DEFAULT NULL,
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending','Approved','Rejected','Checked Out') DEFAULT 'Pending',
    admin_note TEXT DEFAULT NULL,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id) REFERENCES student_details(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES room_details(id) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================
-- COMPLAINT TABLE
-- =========================
CREATE TABLE IF NOT EXISTS complaint_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    type ENUM('Complaint','Feedback','Suggestion') NOT NULL,
    category VARCHAR(50) NOT NULL,
    priority ENUM('Low','Medium','High') DEFAULT 'Medium',
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    admin_response TEXT DEFAULT NULL,
    submitted_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    resolved_date DATETIME DEFAULT NULL,
    status ENUM('Pending','In Progress','Resolved') DEFAULT 'Pending',

    FOREIGN KEY (student_id) REFERENCES student_details(id) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

