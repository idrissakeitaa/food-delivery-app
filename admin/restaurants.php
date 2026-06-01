<?php

session_start();
include("../config/database.php");

$result = mysqli_query(
$conn,
"SELECT * FROM restaurants ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Gestion des Restaurants</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="../assets/css/admin.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

<div class="sidebar">

<h3 class="p-3">
<img src="../assets/images/logo.png" width="50">
<h3>Biba & Mina Food</h3>
</h3>

<a href="dashboard.php">📊 Dashboard</a> <a href="restaurants.php">🏪 Restaurants</a> <a href="foods.php">🍕 Plats</a> <a href="orders.php">📦 Commandes</a> <a href="deliveries.php">🚚 Livraisons</a> <a href="../api/logout.php">🚪 Déconnexion</a>

</div>

<div class="content">

<div class="card shadow mb-4">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<h2>
🏪 Gestion des Restaurants
</h2>

<p class="text-muted">
Ajouter, modifier et gérer les restaurants.
</p>

</div>

<a href="restaurant_add.php"
class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Ajouter un restaurant

</a>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-body">

<table
id="restaurantsTable"
class="table table-hover align-middle">

<thead>

<tr>

<th>Image</th>
<th>Nom</th>
<th>Adresse</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td>

<img
src="../uploads/restaurants/<?php echo $row['image']; ?>"
style="
width:100px;
height:80px;
object-fit:cover;
border-radius:12px;
">

</td>

<td>

<strong>

<?php echo $row['name']; ?>

</strong>

</td>

<td>

<?php echo $row['address']; ?>

</td>

<td>

<a
href="restaurant_edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-outline-primary btn-sm">

Modifier

</a>

<button
class="btn btn-outline-danger btn-sm"
onclick="deleteRestaurant(<?php echo $row['id']; ?>)">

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

$('#restaurantsTable').DataTable({

language:{

url:'//cdn.datatables.net/plug-ins/1.13.8/i18n/fr-FR.json'

}

});

});

function deleteRestaurant(id)
{

Swal.fire({

title:'Supprimer ce restaurant ?',

text:'Cette action est irréversible',

icon:'warning',

showCancelButton:true,

confirmButtonColor:'#dc3545',

confirmButtonText:'Oui supprimer',

cancelButtonText:'Annuler'

}).then((result)=>{

if(result.isConfirmed)
{

window.location =
'restaurant_delete.php?id='+id;

}

});

}

</script>

</body>

</html>
