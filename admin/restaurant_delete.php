<?php

include("../config/database.php");

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM restaurants
WHERE id = $id"
);

header("Location: restaurants.php");
exit();

?>