<?php

if(session_status() === PHP_SESSION_NONE)
{
session_start();
}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Administration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/admin.css">

</head>

<body>

<div class="d-flex">

<div class="sidebar">

<h3 class="text-center py-4">
🍔 Biba Admin
</h3>

<a href="dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="restaurants.php">
<i class="bi bi-shop"></i>
Restaurants
</a>

<a href="foods.php">
<i class="bi bi-cup-hot"></i>
Plats
</a>

<a href="orders.php">
<i class="bi bi-cart-check"></i>
Commandes
</a>

<a href="deliveries.php">
<i class="bi bi-truck"></i>
Livraisons
</a>

<a href="../api/logout.php">
<i class="bi bi-box-arrow-right"></i>
Déconnexion
</a>

</div>

<div class="content p-4">
