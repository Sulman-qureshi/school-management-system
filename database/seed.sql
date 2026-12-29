USE school_management;

INSERT INTO school_classes (grade, section, room) VALUES
    (6, 'A', 'Room 12'), (6, 'B', 'Room 13'),
    (7, 'A', 'Room 14'), (7, 'B', 'Room 15'),
    (8, 'A', 'Room 16'), (8, 'B', 'Room 17'),
    (9, 'A', 'Room 18'), (9, 'B', 'Room 19'),
    (10, 'A', 'Room 20'), (10, 'B', 'Room 21');

INSERT INTO teachers (school_class_id, name, subject, phone, joined_on) VALUES
    (5, 'Fatima Noor', 'Mathematics', '0300-1234567', '2021-08-02'),
    (7, 'Ahmed Raza', 'English', '0321-7654321', '2020-01-13'),
    (1, 'Shazia Bibi', 'Urdu', '0333-4567890', '2019-08-19');

INSERT INTO students (school_class_id, name, roll_no, guardian_name, guardian_phone, monthly_fee, admission_date) VALUES
    (2, 'Ayesha Khan', 41, 'Bilal Khan', '0301-2345678', 2900, '2026-12-29'),
    (7, 'Muhammad Ahmed Raza', 18, 'Shahid Raza', '0322-3456789', 3600, '2026-12-28'),
    (4, 'Fatima Zahra', 63, 'Nasir Mehmood', '0334-4567890', 3200, '2026-12-27'),
    (5, 'Ali Hamza', 92, 'Rana Tariq', '0300-5678901', 3400, '2026-12-26'),
    (10, 'Hira Shahid', 27, 'Shahid Iqbal', '0312-6789012', 3800, '2026-12-24'),
    (1, 'Usman Ghani', 55, 'Abdul Ghani', '0345-7890123', 2900, '2026-12-23');
