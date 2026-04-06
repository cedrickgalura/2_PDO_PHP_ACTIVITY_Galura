<?php
include 'dbconfig.php';

$sql = "UPDATE attendees SET payment_status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(['Paid', 2]);

echo "Record updated successfully";
?>