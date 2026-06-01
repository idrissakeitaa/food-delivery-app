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

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Gestion des Plats</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet"
href="../assets/css/admin.css">

</head>

<body>

<div class="sidebar">

<h3 class="p-3">
<img src="../assets/images/logo.png" width="50">
<h3>Biba & Mina Food</h3>
</h3>

<a href="dashboard.php">
📊 Dashboard
</a>

<a href="restaurants.php">
🏪 Restaurants
</a>

<a href="foods.php">
🍕 Plats
</a>

<a href="orders.php">
📦 Commandes
</a>

<a href="deliveries.php">
🚚 Livraisons
</a>

<a href="../api/logout.php">
🚪 Déconnexion
</a>

</div>

<div class="content">

<div class="card shadow mb-4">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<h2>
🍕 Gestion des Plats
</h2>

<p class="text-muted mb-0">
Ajouter, modifier et gérer tous les plats.
</p>

</div>

<a href="food_add.php"
class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Ajouter un plat

</a>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-body">

<table
id="foodsTable"
class="table table-hover align-middle">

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

<?php

$image = $food['image'];

if(empty($image))
{
$image = "default-food.png";
}

?>

<img
src="../uploads/foods/<?php echo $image; ?>"
style="
width:100px;
height:80px;
object-fit:cover;
border-radius:12px;
">

</td>

<td>

<strong>
<?php echo $food['name']; ?>
</strong>

</td>

<td>

<?php echo $food['restaurant_name']; ?>

</td>

<td>

<span class="badge bg-success">

<?php echo $food['price']; ?> DT

</span>

</td>

<td>

<a
href="food_edit.php?id=<?php echo $food['id']; ?>"
class="btn btn-outline-primary btn-sm">

<i class="bi bi-pencil"></i>

Modifier

</a>

<button
class="btn btn-outline-danger btn-sm"
onclick="deleteFood(<?php echo $food['id']; ?>)">

<i class="bi bi-trash"></i>

Supprimer

</button>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){

$('#foodsTable').DataTable({

language:{

url:'//cdn.datatables.net/plug-ins/1.13.8/i18n/fr-FR.json'

}

});

});

function deleteFood(id)
{

Swal.fire({

title:'Supprimer ce plat ?',

text:'Cette action est irréversible.',

icon:'warning',

showCancelButton:true,

confirmButtonColor:'#dc3545',

confirmButtonText:'Oui supprimer',

cancelButtonText:'Annuler'

}).then((result)=>{

if(result.isConfirmed)
{

window.location =
'food_delete.php?id='+id;

}

});

}

</script>

</body>

</html>
