<?php

session_start();
include("../config/database.php");

$sql = "
SELECT
orders.*,
users.fullname
FROM orders
LEFT JOIN users
ON orders.user_id = users.id
ORDER BY orders.id DESC
";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Gestion des Commandes</title>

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

<h2>
📦 Gestion des Commandes
</h2>

<p class="text-muted">
Suivi des commandes clients.
</p>

</div>

</div>

<div class="card shadow">

<div class="card-body">

<table
id="ordersTable"
class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>
<th>Client</th>
<th>Montant</th>
<th>Statut</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($order = mysqli_fetch_assoc($result)) { ?>

<tr>

<td>

<strong>
#<?php echo $order['id']; ?>
</strong>

</td>

<td>

<?php echo $order['fullname']; ?>

</td>

<td>

<span class="badge bg-success">

<?php echo $order['total_price']; ?> DT

</span>

</td>

<td>

<?php

$status = $order['status'];

if($status=="pending")
{
echo "<span class='badge bg-warning'>En attente</span>";
}
elseif($status=="preparing")
{
echo "<span class='badge bg-info'>Préparation</span>";
}
elseif($status=="delivering")
{
echo "<span class='badge bg-primary'>Livraison</span>";
}
else
{
echo "<span class='badge bg-success'>Terminée</span>";
}

?>

</td>

<td>

<?php echo $order['created_at']; ?>

</td>

<td>

<button
class="btn btn-outline-success btn-sm"
onclick="changeStatus(<?php echo $order['id']; ?>)">

Changer statut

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

$('#ordersTable').DataTable({

language:{

url:'//cdn.datatables.net/plug-ins/1.13.8/i18n/fr-FR.json'

}

});

});

function changeStatus(id)
{

Swal.fire({

title:'Changer le statut ?',

icon:'question',

showCancelButton:true,

confirmButtonText:'Oui',

cancelButtonText:'Annuler'

}).then((result)=>{

if(result.isConfirmed)
{

window.location =
'order_status.php?id='+id;

}

});

}

</script>

</body>

</html>
