<?php

include("../config/database.php");

$id = $_GET['id'];

$delivery = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM deliveries WHERE id=$id"
)
);

$current = $delivery['status'];

if($current=="assigned")
{
$new = "on_the_way";
}
elseif($current=="on_the_way")
{
$new = "delivered";
}
else
{
$new = "delivered";
}

mysqli_query(
$conn,
"UPDATE deliveries
SET status='$new'
WHERE id=$id"
);

header("Location: deliveries.php");
exit();

?>