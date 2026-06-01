<?php

session_start();
include("../config/database.php");

$user_id = $_SESSION['user_id'];

$sql = "
SELECT *
FROM orders
WHERE user_id = $user_id
ORDER BY id DESC
";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mes Commandes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">
</head>

<body>

<div class="container mt-5">

<h2>Mes Commandes</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Total</th>
<th>Statut</th>
<th>Date</th>
</tr>

<?php while($order = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $order['id']; ?></td>

<td><?php echo $order['total_price']; ?> DT</td>

<td><?php echo $order['status']; ?></td>

<td><?php echo $order['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>