<?php
include 'dbconfig.php';

$sql = "DELETE FROM attendees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([3]);

echo "Record deleted successfully";
?>