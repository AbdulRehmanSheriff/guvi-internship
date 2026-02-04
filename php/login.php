<?php
ini_set('display_errors',1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$conn = new mysqli(
    "127.0.0.1",
    "root",
    "",
    "guvi_db",
    3307
);

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => $conn->connect_error
    ]);
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(["success"=>false,"message"=>"User not found"]);
    exit;
}

$stmt->bind_result($hash);
$stmt->fetch();

if (password_verify($password, $hash)) {
    echo json_encode(["success"=>true,"message"=>"Login successful ✅"]);
} else {
    echo json_encode(["success"=>false,"message"=>"Wrong password ❌"]);
}
