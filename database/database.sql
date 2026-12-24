CREATE DATABASE IF NOT EXISTS shaggar_bus;
USE shaggar_bus;

CREATE TABLE IF NOT EXISTS buses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route VARCHAR(120) NOT NULL,
    origin VARCHAR(60) NOT NULL,
    destination VARCHAR(60) NOT NULL,
    departure_time VARCHAR(20) NOT NULL,
    fare INT NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT NOT NULL,
    seat_number INT NOT NULL,
    passenger_name VARCHAR(120) NOT NULL,
    passenger_phone VARCHAR(40) NOT NULL,
    ticket_code VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_bus_seat (bus_id, seat_number),
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE
);

INSERT INTO buses (route, origin, destination, departure_time, fare) VALUES
('Route 04: Mexico -> Megenagna', 'Mexico', 'Megenagna', '07:30 AM', 25),
('Route 12: Piassa -> Kaliti', 'Piassa', 'Kaliti', '08:15 AM', 30),
('Route 08: Bole -> CMC', 'Bole', 'CMC', '09:00 AM', 25);

INSERT INTO bookings (bus_id, seat_number, passenger_name, passenger_phone, ticket_code) VALUES
(1, 1, 'Seed Passenger', '+251900000001', 'SHG-100001'),
(1, 2, 'Seed Passenger', '+251900000002', 'SHG-100002'),
(1, 7, 'Seed Passenger', '+251900000003', 'SHG-100003'),
(1, 14, 'Seed Passenger', '+251900000004', 'SHG-100004');