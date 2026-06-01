<?php

include("../config/database.php");

$id = $_GET['id'];

$order = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM orders WHERE id = $id"
)
);

$current = $order['status'];

if($current == "pending")
{
$new = "preparing";
}
elseif($current == "preparing")
{
$new = "delivering";
}
elseif($current == "delivering")
{
$new = "completed";
}
else
{
$new = "completed";
}

mysqli_query(
$conn,
"UPDATE orders
SET status='$new'
WHERE id=$id"
);

header("Location: orders.php");
exit();

?>