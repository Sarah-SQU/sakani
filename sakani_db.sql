-- Sakani Phase 4 database
-- Run this file in phpMyAdmin (Import tab) after selecting the Sakani database.

CREATE TABLE IF NOT EXISTS study_rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(30) NOT NULL,
    capacity INT NOT NULL,
    location VARCHAR(60) NOT NULL
);

CREATE TABLE IF NOT EXISTS available_rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    building VARCHAR(30) NOT NULL,
    room_number VARCHAR(10) NOT NULL,
    free_places INT NOT NULL,
    status VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS laundry_bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(80) NOT NULL,
    building VARCHAR(30) NOT NULL,
    machine VARCHAR(30) NOT NULL,
    laundry_date DATE NOT NULL,
    time_slot VARCHAR(20) NOT NULL
);


CREATE TABLE IF NOT EXISTS laundry_schedule (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    building VARCHAR(30) NOT NULL,
    machine VARCHAR(30) NOT NULL,
    time_slot VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS checkins (
    checkin_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(80) NOT NULL,
    student_id VARCHAR(10) NOT NULL,
    room_number VARCHAR(10) NOT NULL,
    checkin_date DATE NOT NULL,
    arrival_time VARCHAR(10) NOT NULL,
    before_ten VARCHAR(5) NOT NULL
);

CREATE TABLE IF NOT EXISTS study_bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(80) NOT NULL,
    room_name VARCHAR(30) NOT NULL,
    booking_date DATE NOT NULL,
    start_time VARCHAR(10) NOT NULL,
    duration VARCHAR(20) NOT NULL,
    number_of_students INT NOT NULL,
    equipment VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS room_change_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(80) NOT NULL,
    current_room VARCHAR(10) NOT NULL,
    requested_room VARCHAR(10) NOT NULL,
    reason VARCHAR(500) NOT NULL,
    urgent VARCHAR(5) NOT NULL
);

CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL,
    user_type VARCHAR(20) NOT NULL,
    topic VARCHAR(80) NOT NULL,
    message TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(80) NOT NULL,
    student_id VARCHAR(10) NOT NULL,
    email VARCHAR(120) NOT NULL,
    housing_complex VARCHAR(30) NOT NULL,
    rating VARCHAR(20) NOT NULL,
    services VARCHAR(200),
    comments TEXT
);

CREATE TABLE IF NOT EXISTS login_records (
    login_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(10) NOT NULL,
    role VARCHAR(20) NOT NULL,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Five sample records for each of the three main tables.
INSERT INTO study_rooms (room_name, capacity, location) VALUES
('Room A', 4, 'Building 1'),
('Room B', 6, 'Building 1'),
('Room C', 8, 'Building 2'),
('Room D', 4, 'Building 2'),
('Room E', 10, 'Library Building');

INSERT INTO available_rooms (building, room_number, free_places, status) VALUES
('Building 1', '101', 1, 'Available'),
('Building 1', '204', 2, 'Available'),
('Building 2', '305', 0, 'Full'),
('Building 2', '310', 1, 'Available'),
('Building 3', '112', 0, 'Full');


INSERT INTO laundry_schedule (building, machine, time_slot) VALUES
('Building 1', 'Washer 1', '9:00 AM'),
('Building 1', 'Washer 2', '11:00 AM'),
('Building 2', 'Washer 1', '1:00 PM'),
('Building 2', 'Washer 2', '3:00 PM'),
('Building 3', 'Washer 1', '5:00 PM');

INSERT INTO laundry_bookings (student_name, building, machine, laundry_date, time_slot) VALUES
('Muna Ali', 'Building 1', 'Washer 1', '2026-12-01', '9:00 AM'),
('Sara Ahmed', 'Building 1', 'Washer 2', '2026-12-02', '11:00 AM'),
('Aisha Salem', 'Building 2', 'Washer 1', '2026-12-03', '1:00 PM'),
('Maryam Said', 'Building 2', 'Washer 2', '2026-12-04', '9:00 AM'),
('Noor Khalid', 'Building 1', 'Washer 1', '2026-12-05', '11:00 AM');
