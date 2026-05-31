<?php

include("../config/database.php");

$sql = "SELECT * FROM restaurants";

$result = mysqli_query($conn, $sql);

$restaurants = [];

while($row = mysqli_fetch_assoc($result))
{
    $restaurants[] = $row;
}

echo json_encode($restaurants);

?>