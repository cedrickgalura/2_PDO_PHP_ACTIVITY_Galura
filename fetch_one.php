<?php
include 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM attendees WHERE id = 1");
$stmt->execute();

// Fetch one row
$row = $stmt->fetch();

echo "<pre>";
print_r($row);
echo "</pre>";
?>