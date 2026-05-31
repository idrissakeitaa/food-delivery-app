<?php

session_start();
include("../config/database.php");

$cart_id = $_GET['cart_id'];

mysqli_query(
    $conn,
    "DELETE FROM cart WHERE id = $cart_id"
);

header("Location: ../pages/cart.php");
exit();

?>