<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "food_delivery_db";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $dbname
);

if(!$conn){
    die("Connexion échouée : " . mysqli_connect_error());
}
?>