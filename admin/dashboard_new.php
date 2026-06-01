<?php

session_start();
include("../config/database.php");

$users = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0];
$restaurants = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM restaurants"))[0];
$foods = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM foods"))[0];
$orders = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders"))[0];
$revenue = mysqli_fetch_row(mysqli_query($conn,"SELECT SUM(total_price) FROM orders"))[0] ?? 0;

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Administration Food Delivery</title>

<link rel="stylesheet"
href="../node_modules/admin-lte/dist/css/adminlte.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

<nav class="app-header navbar navbar-expand bg-body">

<div class="container-fluid">

<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link" data-lte-toggle="sidebar" href="#">
<i class="bi bi-list"></i>
</a>
</li>
</ul>

<ul class="navbar-nav ms-auto">
<li class="nav-item">
<span class="nav-link">
Bonjour Admin 👋
</span>
</li>
</ul>

</div>

</nav>

<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

<div class="sidebar-brand">

<a href="dashboard.php" class="brand-link">

<span class="brand-text fw-light">
🍔 Food Delivery
</span>

</a>

</div>

<div class="sidebar-wrapper">

<nav class="mt-2">

<ul class="nav sidebar-menu flex-column">

<li class="nav-item">
<a href="dashboard.php" class="nav-link active">
<i class="nav-icon bi bi-speedometer2"></i>
<p>Tableau de bord</p>
</a>
</li>

<li class="nav-item">
<a href="restaurants.php" class="nav-link">
<i class="nav-icon bi bi-shop"></i>
<p>Restaurants</p>
</a>
</li>

<li class="nav-item">
<a href="foods.php" class="nav-link">
<i class="nav-icon bi bi-cup-hot"></i>
<p>Plats</p>
</a>
</li>

<li class="nav-item">
<a href="orders.php" class="nav-link">
<i class="nav-icon bi bi-cart-check"></i>
<p>Commandes</p>
</a>
</li>

<li class="nav-item">
<a href="deliveries.php" class="nav-link">
<i class="nav-icon bi bi-truck"></i>
<p>Livraisons</p>
</a>
</li>

<li class="nav-item">
<a href="../api/logout.php" class="nav-link">
<i class="nav-icon bi bi-box-arrow-right"></i>
<p>Déconnexion</p>
</a>
</li>

</ul>

</nav>

</div>

</aside>

<main class="app-main">

<div class="app-content-header">

<div class="container-fluid">

<h2>
Tableau de bord
</h2>

</div>

</div>

<div class="app-content">

<div class="container-fluid">

<div class="row">

<div class="col-lg-3 col-6">

<div class="small-box text-bg-primary">

<div class="inner">

<h3><?php echo $users; ?></h3>

<p>Utilisateurs</p>

</div>

</div>

</div>

<div class="col-lg-3 col-6">

<div class="small-box text-bg-success">

<div class="inner">

<h3><?php echo $restaurants; ?></h3>

<p>Restaurants</p>

</div>

</div>

</div>

<div class="col-lg-3 col-6">

<div class="small-box text-bg-warning">

<div class="inner">

<h3><?php echo $foods; ?></h3>

<p>Plats</p>

</div>

</div>

</div>

<div class="col-lg-3 col-6">

<div class="small-box text-bg-danger">

<div class="inner">

<h3><?php echo $orders; ?></h3>

<p>Commandes</p>

</div>

</div>

</div>

</div>

<div class="row">

<div class="col-md-12">

<div class="card">

<div class="card-body text-center">

<h2>
💰 Revenus Totaux
</h2>

<h1>
<?php echo $revenue; ?> DT
</h1>

</div>

</div>

</div>

</div>

<div class="row">

<div class="col-md-12">

<div class="card">

<div class="card-header">
Statistiques générales
</div>

<div class="card mt-4 shadow">

<div class="card-header">

<h5>📦 Dernières Commandes</h5>

</div>

<div class="card-body">

<table class="table table-hover">

<tr>
<th>ID</th>
<th>Montant</th>
<th>Statut</th>
</tr>

<?php

$latest_orders = mysqli_query(
$conn,
"SELECT * FROM orders ORDER BY id DESC LIMIT 5"
);

while($order = mysqli_fetch_assoc($latest_orders))
{

?>

<tr>

<td>#<?php echo $order['id']; ?></td>

<td><?php echo $order['total_price']; ?> DT</td>

<td><?php echo $order['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

<div class="card-body">

<canvas id="statsChart"></canvas>

</div>

</div>

</div>

</div>

</div>

</div>

</main>

<footer class="app-footer">

<strong>
Food Delivery App © 2026
</strong>

</footer>

</div>

<script src="../node_modules/admin-lte/dist/js/adminlte.min.js"></script>

<script>

const ctx =
document.getElementById('statsChart');

new Chart(ctx, {

type:'bar',

data:{

labels:[
'Utilisateurs',
'Restaurants',
'Plats',
'Commandes'
],

datasets:[{

label:'Statistiques',

data:[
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