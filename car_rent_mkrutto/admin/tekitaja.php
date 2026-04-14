<?php
include("config.php");
$id = 1002;
$role = "kasutaja";
$first_name = "Marcus1";
$last_name = "Krutto1";
$email = "marcus1@hkhk.edu.ee";
$phone = "+372 56565656";
$password = "Passw0rd";
$creation = date('d-m-y H:i:s');
$username = "mkrutto1";

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (id, role, first_name, last_name, email, phone, password_hash, created_at, username) VALUES ('$id','$role','$first_name','$last_name','$email','$phone','$hash','$creation','$username')";
mysqli_query($yhendus, $sql);
echo "Kasutaja loodud!";
?>