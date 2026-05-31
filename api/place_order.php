<?php

session_start();
include("../config/database.php");

$user_id = $_SESSION['user_id'];

$sql = "
SELECT cart.*, foods.price
FROM cart
INNER JOIN foods
ON cart.food_id = foods.id
WHERE cart.user_id = $user_id
";

$result = mysqli_query($conn, $sql);

$total = 0;

while($item = mysqli_fetch_assoc($result))
{
    $total += $item['price'] * $item['quantity'];
}

mysqli_query(
    $conn,
    "INSERT INTO orders(user_id,total_price)
     VALUES($user_id,$total)"
);

$order_id = mysqli_insert_id($conn);

$result = mysqli_query($conn, $sql);

while($item = mysqli_fetch_assoc($result))
{
    mysqli_query(
        $conn,
        "INSERT INTO order_details(order_id,food_id,quantity)
         VALUES(
         $order_id,
         {$item['food_id']},
         {$item['quantity']}
         )"
    );
}

mysqli_query(
    $conn,
    "DELETE FROM cart WHERE user_id = $user_id"
);

header("Location: ../pages/payment.php?order_id=".$order_id);
exit();

?>