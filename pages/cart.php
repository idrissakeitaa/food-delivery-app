<?php

session_start();

include("../config/database.php");

$user_id = $_SESSION['user_id'];

$sql = "
SELECT
cart.id,
foods.name,
foods.price,
foods.image,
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
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Mon Panier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="home.php">
🍔 Biba & Mina Food
</a>

<a href="restaurants.php"
class="btn btn-warning">

Continuer les achats

</a>

</div>

</nav>

<div class="container py-5">

<h1 class="mb-5">
🛒 Mon Panier
</h1>

<?php while($item = mysqli_fetch_assoc($result)) {

$subtotal = $item['price'] * $item['quantity'];

$total += $subtotal;

?>

<div class="card mb-4 shadow">

<div class="row g-0">

<div class="col-md-3">

<img
src="../uploads/foods/<?php echo $item['image']; ?>"
class="img-fluid rounded-start"
style="height:200px;width:100%;object-fit:cover;">

</div>

<div class="col-md-9">

<div class="card-body">

<h4>

<?php echo $item['name']; ?>

</h4>

<h5 class="text-success">

<?php echo $item['price']; ?> DT

</h5>

<p>

Quantité :

<a
href="../api/update_cart.php?cart_id=<?php echo $item['id']; ?>&action=decrease"
class="btn btn-danger btn-sm">

-

</a>

<span class="mx-3">

<?php echo $item['quantity']; ?>

</span>

<a
href="../api/update_cart.php?cart_id=<?php echo $item['id']; ?>&action=increase"
class="btn btn-success btn-sm">

+

</a>

</p>

<h5>

Sous-total :
<?php echo $subtotal; ?> DT

</h5>

<a
href="../api/remove_from_cart.php?cart_id=<?php echo $item['id']; ?>"
class="btn btn-outline-danger">

Supprimer

</a>

</div>

</div>

</div>

</div>

<?php } ?>

<div class="card shadow p-4 text-center">

<h2>

Total :
<?php echo $total; ?> DT

</h2>

<a
href="../api/place_order.php"
class="btn btn-primary btn-lg mt-3">

Valider la commande

</a>

</div>

</div>

</body>

</html>