<?php

session_start();

include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    die("Veuillez vous connecter");
}

$user_id = $_SESSION['user_id'];
$food_id = $_GET['food_id'];

$check = mysqli_query(
    $conn,
    "SELECT * FROM cart
     WHERE user_id = $user_id
     AND food_id = $food_id"
);

if(mysqli_num_rows($check) > 0)
{
    mysqli_query(
        $conn,
        "UPDATE cart
         SET quantity = quantity + 1
         WHERE user_id = $user_id
         AND food_id = $food_id"
    );
}
else
{
    mysqli_query(
        $conn,
        "INSERT INTO cart(user_id,food_id,quantity)
         VALUES($user_id,$food_id,1)"
    );
}

header("Location: ../pages/cart.php");
exit();