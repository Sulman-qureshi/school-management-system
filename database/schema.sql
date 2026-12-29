CREATE DATABASE IF NOT EXISTS school_management
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_management;

CREATE TABLE school_classes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    grade TINYINT UNSIGNED NOT NULL,
    section VARCHAR(2) NOT NULL,
    room VARCHAR(50) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE students (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    school_class_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    roll_no INT UNSIGNED NOT NULL,
    guardian_name VARCHAR(120) NOT NULL,
    guardian_phone VARCHAR(20) NOT NULL,
    date_of_birth DATE NULL,
    monthly_fee INT UNSIGNED NOT NULL DEFAULT 0,
    admission_date DATE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY students_class_roll (school_class_id, roll_no),
    FOREIGN KEY (school_class_id) REFERENCES school_classes (id) ON DELETE CASCADE
);

CREATE TABLE teachers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    school_class_id BIGINT UNSIGNED NULL,
    name VARCHAR(120) NOT NULL,
    subject VARCHAR(80) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    joined_on DATE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (school_class_id) REFERENCES school_classes (id) ON DELETE SET NULL
);

CREATE TABLE fee_payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NOT NULL,
    amount INT UNSIGNED NOT NULL,
    month VARCHAR(7) NOT NULL,
    paid_on DATE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    KEY fee_payments_month_student (month, student_id),
    FOREIGN KEY (student_id) REFERENCES students (id) ON DELETE CASCADE
);

CREATE TABLE attendance (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') NOT NULL DEFAULT 'present',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY attendance_student_date (student_id, date),
    FOREIGN KEY (student_id) REFERENCES students (id) ON DELETE CASCADE
);
