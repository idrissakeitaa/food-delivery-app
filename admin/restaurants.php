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

<title>Restaurants</title>

<link rel="stylesheet"
href="../node_modules/admin-lte/dist/css/adminlte.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-3">

<h2>Gestion des Restaurants</h2>

<a href="restaurant_add.php"
class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Ajouter

</a>

</div>

<table id="restaurantsTable"
class="table table-bordered table-striped">

<thead>

<tr>

<th>ID</th>

<th>Image</th>

<th>Nom</th>

<th>Adresse</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<img
src="../images/restaurants/<?php echo $row['image']; ?>"
width="80"
height="60"
style="object-fit:cover; border-radius:8px;">

</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['address']; ?></td>

<td>

<a href="restaurant_edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Modifier

</a>

<a href="restaurant_delete.php?id=<?php echo $row['id']; ?>"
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

$('#restaurantsTable').DataTable();

});

</script>

</body>

</html>