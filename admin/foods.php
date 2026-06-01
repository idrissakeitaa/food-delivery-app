<?php

session_start();
include("../config/database.php");

$sql = "
SELECT foods.*, restaurants.name AS restaurant_name
FROM foods
LEFT JOIN restaurants
ON foods.restaurant_id = restaurants.id
ORDER BY foods.id DESC
";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Gestion des Plats</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-3">

<h2>Gestion des Plats</h2>

<a href="food_add.php"
class="btn btn-success">

Ajouter un plat

</a>

</div>

<table
id="foodsTable"
class="table table-bordered table-striped">

<thead>

<tr>

<th>Image</th>
<th>Nom</th>
<th>Restaurant</th>
<th>Prix</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($food = mysqli_fetch_assoc($result)) { ?>

<tr>

<td>

<?php if($food['image']) { ?>

<?php

$image = $food['image'];

if(empty($image))
{
    $image = "default-food.png";
}

?>

<img
src="../uploads/foods/<?php echo $image; ?>"
width="80"
height="60"
style="object-fit:cover;">

<?php } ?>

</td>

<td>
<?php echo $food['name']; ?>
</td>

<td>
<?php echo $food['restaurant_name']; ?>
</td>

<td>
<?php echo $food['price']; ?> DT
</td>

<td>

<a href="food_edit.php?id=<?php echo $food['id']; ?>"
class="btn btn-primary btn-sm">

Modifier

</a>

<a href="food_delete.php?id=<?php echo $food['id']; ?>"
class="btn btn-danger btn-sm">

Supprimer

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){
$('#foodsTable').DataTable();
});

</script>

</body>

</html>