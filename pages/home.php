<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Accueil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<h1>
Bienvenue <?php echo $_SESSION['fullname']; ?>
</h1>

<hr>

<a href="restaurants.php" class="btn btn-success">
Voir les restaurants
</a>

<a href="cart.php" class="btn btn-warning">
Mon panier
</a>

<a href="../api/logout.php" class="btn btn-danger">
Déconnexion
</a>

</div>

</body>
</html>