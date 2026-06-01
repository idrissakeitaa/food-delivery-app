<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Biba & Mina Food</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
🍔 Biba & Mina Food
</a>

<div>

<a href="cart.php" class="btn btn-warning me-2">
<i class="bi bi-cart-fill"></i>
Panier
</a>

<a href="../api/logout.php" class="btn btn-danger">
Déconnexion
</a>

</div>

</div>

</nav>

<!-- Hero Section -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1 class="display-3 fw-bold mb-4">
Commandez vos repas préférés
</h1>

<p class="lead mb-4">
Bienvenue
<strong>
<?php echo $_SESSION['fullname']; ?>
</strong>

👋

Découvrez les meilleurs restaurants
et faites-vous livrer rapidement.
</p>

<a href="restaurants.php"
class="btn btn-success btn-lg px-5">

Explorer les restaurants

</a>

</div>

<div class="col-lg-6 text-center">

<img
src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=900"
class="img-fluid rounded-4 shadow-lg"
style="max-height:500px;object-fit:cover;">

</div>

</div>

</div>

</section>

<!-- Avantages -->

<section class="py-5 bg-light">

<div class="container">

<div class="row text-center">

<div class="col-md-4">

<div class="card p-4 shadow-sm">

<h1>🍕</h1>

<h4>Restaurants variés</h4>

<p>
Choisissez parmi plusieurs restaurants.
</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 shadow-sm">

<h1>⚡</h1>

<h4>Livraison rapide</h4>

<p>
Recevez votre commande rapidement.
</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 shadow-sm">

<h1>💳</h1>

<h4>Paiement sécurisé</h4>

<p>
Paiement simple et sécurisé.
</p>

</div>

</div>

</div>

</div>

</section>

<footer class="bg-dark text-white text-center py-4">

 Biba & Mina Food© 2026

</footer>

</body>

</html>