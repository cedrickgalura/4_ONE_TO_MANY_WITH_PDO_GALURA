<?php
include 'dbconfig.php';

$sql = "SELECT 
            customers.customer_id,
            customers.name,
            customers.gender,
            customers.age,
            customers.religion,
            customers.email,
            destinations.location,
            packages.package_name,
            packages.price,
            bookings.booking_date,
            payments.amount
        FROM bookings
        JOIN customers ON bookings.customer_id = customers.customer_id
        JOIN packages ON bookings.package_id = packages.package_id
        JOIN destinations ON packages.destination_id = destinations.destination_id
        LEFT JOIN payments ON bookings.booking_id = payments.booking_id
        ORDER BY bookings.booking_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Records</title>
    <style>
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; color: white; font-size: 12px; }
        .btn-add { background: #28a745; padding: 10px 15px; display: inline-block; margin-bottom: 15px; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-delete { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; }
    </style>
</head>
<body>

    <h2>Tourism Records</h2>

    <a href="insert.php" class="btn btn-add">➕ Add New Booking</a>

    <table border="1" cellpadding="10">
        <tr style="background-color: #eee;">
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Religion</th>
            <th>Email</th>
            <th>Destination</th>
            <th>Package</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>

        <?php foreach($result as $row): ?>
        <tr>
            <td><?= $row['customer_id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['gender'] ?></td>
            <td><?= $row['age'] ?></td>
            <td><?= $row['religion'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['location'] ?></td>
            <td><?= $row['package_name'] ?></td>
            <td>₱<?= number_format($row['price'], 2) ?></td>
            <td>
                <a href="update.php?id=<?= $row['customer_id'] ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?= $row['customer_id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>