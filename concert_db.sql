CREATE DATABASE concert_db;
USE concert_db;

CREATE TABLE attendees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    ticket_type VARCHAR(50),
    seat_number VARCHAR(10),
    concert_date DATE,
    payment_status VARCHAR(20)
);

INSERT INTO attendees (name, email, ticket_type, seat_number, concert_date, payment_status) VALUES
('John Doe', 'john@gmail.com', 'VIP', 'A1', '2026-05-01', 'Paid'),
('Jane Smith', 'jane@gmail.com', 'Regular', 'B12', '2026-05-01', 'Pending'),
('Mark Lee', 'mark@gmail.com', 'VIP', 'A2', '2026-05-01', 'Paid');