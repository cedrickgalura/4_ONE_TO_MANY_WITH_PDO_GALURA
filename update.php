<?php
include 'dbconfig.php';

$id = 1;
$newName = "Updated Name";

$sql = "UPDATE customers SET name = :name WHERE customer_id = :id";
$stmt = $conn->prepare($sql);

$stmt->execute([
    ':name' => $newName,
    ':id' => $id
]);

echo "Updated successfully!";
?>