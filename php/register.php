<?php
header('Content-Type: application/json');

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "guvi_db";

$conn = new mysqli($host, $user, $pass, $db,3307);

if ($conn->connect_error) {
    echo json_encode(["message" => "DB connection failed"]);
    exit;
}

// Get data safely
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    echo json_encode(["message" => "Invalid input"]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Prepared statement
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode(["message" => "Registration successful ✅"]);
} else {
    echo json_encode(["message" => "Registration failed ❌"]);
}

$stmt->close();
$conn->close();

