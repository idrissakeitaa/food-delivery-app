<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("../config/database.php");

$sql = "SELECT * FROM restaurants";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nos Restaurants</title>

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

<a href="home.php" class="btn btn-warning">
Accueil
</a>

</div>

</nav>

<section class="py-5">

<div class="container">

<h1 class="text-center fw-bold mb-5">
🍽️ Nos Restaurants
</h1>

<div class="row">

<?php while($restaurant = mysqli_fetch_assoc($result)) { ?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="card restaurant-card shadow">

<img
src="../uploads/restaurants/<?php echo $restaurant['image']; ?>">

<div class="card-body">

<h4 class="fw-bold">
<?php echo $restaurant['name']; ?>
</h4>

<p class="text-muted">

<i class="bi bi-geo-alt-fill text-danger"></i>

<?php echo $restaurant['address']; ?>

</p>

<div class="mb-3">

<span class="text-warning">
★★★★★
</span>

<span class="text-muted">
4.9
</span>

</div>

<div class="d-flex justify-content-between align-items-center">

<span class="badge bg-success">
🚚 Livraison rapide
</span>

<a
href="restaurant_details.php?id=<?php echo $restaurant['id']; ?>"
class="btn btn-primary">

Voir les plats

</a>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<footer class="bg-dark text-white text-center py-4">

© 2026 Biba & Mina Food

</footer>

</body>

</html>