<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "PRAC_6";

$connect = new mysqli($servername, $username, $password);

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!$connect->query($sql)) {
    die("Error creating database: " . $connect->error);
}

$connect->select_db($dbname);

$table_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    gender VARCHAR(10),
    mobile VARCHAR(15),
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if (!$connect->query($table_sql)) {
    die("Error creating table: " . $connect->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = htmlspecialchars($_POST['fname']);
    $lname = htmlspecialchars($_POST['lname']);
    $gender = htmlspecialchars($_POST['gender'] ?? '');
    $mobile = htmlspecialchars($_POST['mobile'] ?? '');
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $connect->prepare("INSERT INTO users (fname, lname, gender, mobile, email, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $fname, $lname, $gender, $mobile, $email, $password);

    if ($stmt->execute()) {
        echo "New record inserted successfully!";
    } else {
        echo "Error inserting record: " . $stmt->error;
    }

    $stmt->close();
}

$connect->close();
?>