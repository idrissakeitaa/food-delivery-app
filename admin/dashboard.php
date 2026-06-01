<?php

session_start();

include("../config/database.php");

$users = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM users")
)[0];

$restaurants = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM restaurants")
)[0];

$foods = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM foods")
)[0];

$orders = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM orders")
)[0];

$deliveries = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM deliveries")
)[0];

$revenue = mysqli_fetch_row(
mysqli_query($conn,"SELECT SUM(total_price) FROM orders")
)[0];

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

<h1 class="mb-4">
📊 Tableau de Bord Administrateur
</h1>

<p class="text-muted">
Bienvenue dans le panneau de gestion de Biba & Mina Food.
</p>

<div class="row">

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>
👥 Utilisateurs
</h5>
<h2><?php echo $users; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>
🏪 Restaurants
</h5>
<h2><?php echo $restaurants; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>
🍕 Plats
</h5>
<h2><?php echo $foods; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>
📦 Commandes
</h5>
<h2><?php echo $orders; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>
🚚 Livraisons
</h5>
<h2><?php echo $deliveries; ?></h2>
</div>
</div>
</div>

</div>

<div class="row mt-4">

<div class="col-md-12">

<div class="card shadow">

<div class="card-body text-center">

<h4>
💰 Revenus Totaux
</h4>

<h1>
<?php echo $revenue ?? 0; ?> DT
</h1>

</div>

</div>

</div>

</div>

<div class="card mt-4 shadow">

<div class="card-body">

<canvas id="ordersChart"></canvas>

</div>

</div>

</div>

<script>

const ctx = document.getElementById('ordersChart');

new Chart(ctx, {

type: 'bar',

data: {

labels: [
'Utilisateurs',
'Restaurants',
'Plats',
'Commandes'
],

datasets: [{

label: 'Statistiques',

data: [
<?php echo $users; ?>,
<?php echo $restaurants; ?>,
<?php echo $foods; ?>,
<?php echo $orders; ?>
]

}]

}

});

</script>

</body>

</html>