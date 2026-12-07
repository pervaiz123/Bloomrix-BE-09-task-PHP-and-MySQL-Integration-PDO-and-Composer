-- ==================================================
-- BE09: STUDENT MANAGEMENT SYSTEM
-- Dedicated MySQL database and student table.
-- ==================================================

CREATE DATABASE IF NOT EXISTS be09_student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE be09_student_management;

CREATE TABLE IF NOT EXISTS students (
    student_id INT UNSIGNED AUTO_INCREMENT,

    admission_number VARCHAR(30) NOT NULL,

    first_name VARCHAR(60) NOT NULL,

    last_name VARCHAR(60) NOT NULL,

    email VARCHAR(254) NOT NULL,

    phone VARCHAR(25) NULL,

    date_of_birth DATE NULL,

    address TEXT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (student_id),

    CONSTRAINT uq_be09_admission_number
        UNIQUE (admission_number),

    CONSTRAINT uq_be09_student_email
        UNIQUE (email),

    INDEX idx_be09_student_name (
        last_name,
        first_name
    ),

    INDEX idx_be09_student_created_at (created_at)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;