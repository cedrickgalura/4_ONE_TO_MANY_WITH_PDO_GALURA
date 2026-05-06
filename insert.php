<?php
include 'dbconfig.php';

$message = "";
$packages = $conn->query("SELECT * FROM packages")->fetchAll();

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $gender = $_POST['gender']; 
    $age = $_POST['age'];       
    $religion = $_POST['religion']; 
    $email = $_POST['email'];
    $package_id = $_POST['package'];
    $booking_date = $_POST['booking_date'];
    $payment_amount = $_POST['payment_amount'];
    $payment_date = $_POST['payment_date'];

    $stmt = $conn->prepare("SELECT * FROM packages WHERE package_id = :pid");
    $stmt->execute([':pid' => $package_id]);
    $package = $stmt->fetch();

    if($package){
        try {
            // INSERT CUSTOMER with new columns
            $stmt = $conn->prepare("INSERT INTO customers (name, gender, age, religion, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $gender, $age, $religion, $email]);

            $customer_id = $conn->lastInsertId();

            $stmt = $conn->prepare("INSERT INTO bookings (customer_id, package_id, booking_date) VALUES (?, ?, ?)");
            $stmt->execute([$customer_id, $package_id, $booking_date]);

            $booking_id = $conn->lastInsertId();

            $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_date) VALUES (?, ?, ?)");
            $stmt->execute([$booking_id, $payment_amount, $payment_date]);

            $message = "✅ Booking successful!";
        } catch(PDOException $e){
            $message = "❌ Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Form</title>
    <style>
        .nav-btn { display: inline-block; margin-bottom: 20px; padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-family: Arial; }
    </style>
</head>
<body>
    <a href="display.php" class="nav-btn">⬅️ Back to All Records</a>

    <h2>Tourism Booking Form</h2>
    <p><strong><?= $message ?></strong></p>

    <form method="POST">
        Name: <input type="text" name="name" required><br><br>
        
        Gender: 
        <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select><br><br>

        Age: <input type="number" name="age" required><br><br>
        Religion: <input type="text" name="religion" required><br><br>
        Email: <input type="email" name="email" required><br><br>

        Package:
        <select name="package" required>
            <?php foreach($packages as $p): ?>
                <option value="<?= $p['package_id'] ?>">
                    <?= $p['package_name'] ?> - ₱<?= $p['price'] ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        Booking Date: <input type="date" name="booking_date" required><br><br>
        Payment Amount: <input type="number" name="payment_amount" required><br><br>
        Payment Date: <input type="date" name="payment_date" required><br><br>

        <button name="submit" type="submit">Submit Booking</button>
    </form>
</body>
</html>