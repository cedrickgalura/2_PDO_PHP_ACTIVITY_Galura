<?php
include 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM attendees");
$stmt->execute();
$rows = $stmt->fetchAll();
?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Ticket</th>
    <th>Seat</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php foreach($rows as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['ticket_type'] ?></td>
    <td><?= $row['seat_number'] ?></td>
    <td><?= $row['concert_date'] ?></td>
    <td><?= $row['payment_status'] ?></td>
</tr>
<?php endforeach; ?>

</table>