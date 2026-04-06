<?php
include 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM attendees");
$stmt->execute();

// Fetch all rows
$result = $stmt->fetchAll();

echo "<pre>";
print_r($result);
echo "</pre>";
?>