<?php

session_start();
include("../config/database.php");

$order_id = $_POST['order_id'];
$method = $_POST['payment_method'];

$order = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM orders WHERE id = $order_id"
));

$amount = $order['total_price'];

mysqli_query(
$conn,
"INSERT INTO payments(
order_id,
amount,
payment_method,
payment_status
)
VALUES(
$order_id,
$amount,
'$method',
'paid'
)"
);

header("Location: ../api/delivery.php?order_id=".$order_id);
exit();

?>