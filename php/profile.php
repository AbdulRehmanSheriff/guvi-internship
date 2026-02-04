<?php
header("Content-Type: application/json");

require '../vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");

$db = $client->guvi_db;
$collection = $db->profiles;

$action = $_POST['action'];
$email  = $_POST['email'];


if ($action == "save") {

    $data = [
        "email" => $email,
        "name" => $_POST['name'],
        "age" => $_POST['age'],
        "phone" => $_POST['phone'],
        "address" => $_POST['address'],
        "bio" => $_POST['bio']
    ];

    $collection->updateOne(
        ["email" => $email],
        ['$set' => $data],
        ["upsert" => true]
    );

    echo json_encode(["success" => true, "message" => "Profile saved successfully ✅"]);
    exit;
}


if ($action == "get") {

    $user = $collection->findOne(["email" => $email]);

    if ($user) {
        echo json_encode(["success" => true, "data" => $user]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit;
}
