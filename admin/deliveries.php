<?php

session_start();
include("../config/database.php");

$result = mysqli_query(
$conn,
"SELECT * FROM deliveries ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Gestion des Livraisons</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Gestion des Livraisons</h2>

<table
id="deliveryTable"
class="table table-bordered table-striped">

<thead>

<tr>

<th>ID</th>
<th>Commande</th>
<th>Livreur</th>
<th>Statut</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($delivery = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $delivery['id']; ?></td>

<td>#<?php echo $delivery['order_id']; ?></td>

<td><?php echo $delivery['delivery_person']; ?></td>

<td>

<?php

if($delivery['status']=="assigned")
{
echo "<span class='badge bg-warning'>Assigné</span>";
}
elseif($delivery['status']=="on_the_way")
{
echo "<span class='badge bg-primary'>En route</span>";
}
else
{
echo "<span class='badge bg-success'>Livré</span>";
}

?>

</td>

<td><?php echo $delivery['created_at']; ?></td>

<td>

<a
href="delivery_status.php?id=<?php echo $delivery['id']; ?>"
class="btn btn-success btn-sm">

Changer statut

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

$('#deliveryTable').DataTable();

});

</script>

</body>

</html>