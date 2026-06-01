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
<html>

<head>

<meta charset="UTF-8">

<title>Gestion des Commandes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Gestion des Commandes</h2>

<table
id="ordersTable"
class="table table-bordered table-striped">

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

<td><?php echo $order['id']; ?></td>

<td><?php echo $order['fullname']; ?></td>

<td><?php echo $order['total_price']; ?> DT</td>

<td>

<?php

$status = $order['status'];

if($status == "pending")
{
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($status == "preparing")
{
echo "<span class='badge bg-info'>Preparing</span>";
}
elseif($status == "delivering")
{
echo "<span class='badge bg-primary'>Delivering</span>";
}
else
{
echo "<span class='badge bg-success'>Completed</span>";
}

?>

</td>

<td><?php echo $order['created_at']; ?></td>

<td>

<a
href="order_status.php?id=<?php echo $order['id']; ?>"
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

$('#ordersTable').DataTable();

});

</script>

</body>

</html>