<?php

session_start();

include("../config/database.php");

$user_id = $_SESSION['user_id'];

$sql = "
SELECT
cart.id,
foods.name,
foods.price,
cart.quantity
FROM cart
INNER JOIN foods
ON cart.food_id = foods.id
WHERE cart.user_id = $user_id
";

$result = mysqli_query($conn,$sql);

$total = 0;

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Mon Panier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<h2>Mon Panier</h2>

<table class="table table-bordered">

<tr>
<th>Plat</th>
<th>Prix</th>
<th>Quantité</th>
<th>Sous-total</th>
<th>Action</th>
</tr>

<?php while($item = mysqli_fetch_assoc($result)) {

$subtotal = $item['price'] * $item['quantity'];

$total += $subtotal;

?>

<tr>

<td><?php echo $item['name']; ?></td>

<td><?php echo $item['price']; ?> DT</td>

<td>

<a href="../api/update_cart.php?cart_id=<?php echo $item['id']; ?>&action=decrease"
class="btn btn-danger btn-sm">
-
</a>

<?php echo $item['quantity']; ?>

<a href="../api/update_cart.php?cart_id=<?php echo $item['id']; ?>&action=increase"
class="btn btn-success btn-sm">
+
</a>

</td>

<td><?php echo $subtotal; ?> DT</td>
<td>

<a href="../api/remove_from_cart.php?cart_id=<?php echo $item['id']; ?>"
class="btn btn-danger">
Supprimer
</a>

</td>

</tr>

<?php } ?>

</table>

<h3>Total : <?php echo $total; ?> DT</h3>
<br><br>

<a href="../api/place_order.php"
class="btn btn-primary">
Valider la commande
</a>

</div>

</body>

</html>