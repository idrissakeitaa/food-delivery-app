<?php

session_start();
include("../config/database.php");

$restaurant_id = $_GET['id'];

$sql = "
SELECT *
FROM foods
WHERE restaurant_id = $restaurant_id
";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Nos Plats</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="home.php">
🍔 Biba & Mina Food
</a>

<a href="restaurants.php"
class="btn btn-warning">

⬅ Retour

</a>

</div>

</nav>

<div class="container py-5">

<h1 class="text-center fw-bold mb-5">
🍕 Nos Plats
</h1>

<div class="row">

<?php while($food = mysqli_fetch_assoc($result)) { ?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="card restaurant-card shadow h-100">

<img
src="../uploads/foods/<?php echo $food['image']; ?>"
class="card-img-top">

<div class="card-body">

<h4 class="fw-bold">

<?php echo $food['name']; ?>

</h4>

<p class="text-muted">

<?php echo $food['description']; ?>

</p>

<div class="mb-3">

<span class="text-warning">
⭐⭐⭐⭐⭐
</span>

<span class="text-muted">
4.9
</span>

</div>

<h3 class="text-success fw-bold">

<?php echo $food['price']; ?> DT

</h3>

<a
href="../api/add_to_cart.php?food_id=<?php echo $food['id']; ?>"
class="btn btn-success w-100 mt-3">

<i class="bi bi-cart-plus"></i>

Ajouter au panier

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<footer class="bg-dark text-white text-center py-3">

© 2026 Biba & Mina Food

</footer>

</body>

</html>