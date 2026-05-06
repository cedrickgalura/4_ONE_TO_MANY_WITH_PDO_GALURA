<?php
include 'dbconfig.php'; // Includes the PDO connection

$message = "";

// Check if an ID was submitted via the form or URL
if (isset($_REQUEST['id']) && !empty($_REQUEST['id'])) {
    $id = $_REQUEST['id'];

    try {
        // Start a transaction to handle the foreign key dependencies
        $conn->beginTransaction();

        // 1. Delete payments first to avoid constraint violations
        $sql1 = "DELETE FROM payments WHERE booking_id IN (SELECT booking_id FROM bookings WHERE customer_id = :id)";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->execute([':id' => $id]);

        // 2. Delete the bookings linked to the customer
        $sql2 = "DELETE FROM bookings WHERE customer_id = :id";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->execute([':id' => $id]);

        // 3. Finally, delete the customer record
        $sql3 = "DELETE FROM customers WHERE customer_id = :id";
        $stmt3 = $conn->prepare($sql3);
        $stmt3->execute([':id' => $id]);

        // If all queries succeed, commit the changes
        $conn->commit();
        $message = "✅ Success: Record ID $id and all related bookings/payments have been deleted.";

    } catch (Exception $e) {
        // If any step fails (like the error in your screenshot), undo everything
        $conn->rollBack();
        $message = "❌ Error deleting record: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Record</title>
</head>
<body>

    <h2>Delete Tourism Record</h2>
    
    <?php if ($message != ""): ?>
        <p><strong><?= $message ?></strong></p>
    <?php endif; ?>

    <p>Enter the <strong>Customer ID</strong> you wish to remove from the database.</p>
    
    <form method="POST" action="delete.php">
        <label>Customer ID:</label>
        <input type="number" name="id" required placeholder="Enter ID here">
        <button type="submit" name="delete_btn" onclick="return confirm('This will permanently delete the customer and all their bookings. Proceed?')">
            Delete Record
        </button>
    </form>

    <br>
    <hr>
    <a href="display.php">⬅️ Back to All Records</a>

</body>
</html>