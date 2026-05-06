<?php
$host = "localhost";
$dbname = "tourism_db";
$username = "root";
$password = ""; // leave blank in XAMPP

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // set error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // success message
    // echo "Connected successfully";

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>