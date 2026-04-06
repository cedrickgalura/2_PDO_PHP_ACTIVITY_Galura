<?php
include 'dbconfig.php';

$sql = "INSERT INTO attendees (name, email, ticket_type, seat_number, concert_date, payment_status)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    'Alice Brown',
    'alice@gmail.com',
    'Regular',
    'C5',
    '2026-05-01',
    'Paid'
]);

echo "Record inserted successfully";
?>