<?php
require '../vendor/autoload.php';

$email = $_POST['email'];

$redis = new Predis\Client();

$redis->del($email);

echo "success";
?>
