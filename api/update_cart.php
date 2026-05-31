<?php

session_start();
include("../config/database.php");

$cart_id = $_GET['cart_id'];
$action = $_GET['action'];

if($action == "increase")
{
    mysqli_query(
        $conn,
        "UPDATE cart SET quantity = quantity + 1 WHERE id = $cart_id"
    );
}

if($action == "decrease")
{
    mysqli_query(
        $conn,
        "UPDATE cart
         SET quantity = quantity - 1
         WHERE id = $cart_id
         AND quantity > 1"
    );
}

header("Location: ../pages/cart.php");
exit();

?>