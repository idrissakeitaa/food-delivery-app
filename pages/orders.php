<?php

session_start();
include("../config/database.php");

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
$conn,
"SELECT * FROM orders
WHERE user_id=$user_id
ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Mes Commandes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<h1 class="mb-5">
📦 Mes Commandes
</h1>

<?php while($order=mysqli_fetch_assoc($result)){ ?>

<div class="card shadow mb-4">

<div class="card-body">

<h4>
Commande #<?php echo $order['id']; ?>
</h4>

<h5>
💰 <?php echo $order['total_price']; ?> DT
</h5>

<p>
📅 <?php echo $order['created_at']; ?>
</p>

<span class="badge bg-primary">

<?php echo $order['status']; ?>

</span>

<a
href="delivery_status.php?order_id=<?php echo $order['id']; ?>"
class="btn btn-success float-end">

Suivre livraison

</a>

</div>

</div>

<?php } ?>

</div>

</body>

</html>
