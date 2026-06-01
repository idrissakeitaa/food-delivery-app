<?php

include("../config/database.php");

$id = $_GET['id'];

/*
Supprimer d'abord les détails
de commandes liés au plat
*/

mysqli_query(
$conn,
"DELETE FROM order_details
WHERE food_id = $id"
);

/*
Puis supprimer le plat
*/

mysqli_query(
$conn,
"DELETE FROM foods
WHERE id = $id"
);

header("Location: foods.php");
exit();

?>
