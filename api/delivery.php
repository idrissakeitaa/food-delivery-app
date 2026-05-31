<?php

session_start();
include("../config/database.php");

$order_id = $_GET['order_id'];

$delivery_persons = [
    "Junior",
    "Mohamed",
    "Jean",
    "Choco",
    "Amina",
    "Djeneba",
    "Fortès",
];

$delivery_person =
$delivery_persons[array_rand($delivery_persons)];

mysqli_query(
$conn,
"INSERT INTO deliveries(
order_id,
delivery_person,
status
)
VALUES(
$order_id,
'$delivery_person',
'assigned'
)"
);

header(
"Location: ../pages/delivery_status.php?order_id=".$order_id
);

exit();

?>