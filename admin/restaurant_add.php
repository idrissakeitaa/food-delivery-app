<?php

include("../config/database.php");

if(isset($_POST['submit']))
{

$name = $_POST['name'];
$address = $_POST['address'];

$image = $_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"../uploads/restaurants/".$image
);

mysqli_query(
$conn,
"INSERT INTO restaurants(name,address,image)
VALUES('$name','$address','$image')"
);

header("Location: restaurants.php");
exit();

}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Ajouter Restaurant</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="../assets/css/admin.css">

</head>

<body>

<div class="sidebar">

<h3 class="p-3">
<img src="../assets/images/logo.png" width="50">
<h3>Biba & Mina Food</h3>
</h3>

<a href="dashboard.php">📊 Dashboard</a> <a href="restaurants.php">🏪 Restaurants</a> <a href="foods.php">🍕 Plats</a> <a href="orders.php">📦 Commandes</a> <a href="deliveries.php">🚚 Livraisons</a> <a href="../api/logout.php">🚪 Déconnexion</a>

</div>

<div class="content">

<div class="card shadow">

<div class="card-body">

<h2 class="mb-4">
🏪 Ajouter un Restaurant
</h2>

<a href="restaurants.php"
class="btn btn-secondary mb-4">

⬅ Retour

</a>

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">
Nom du restaurant
</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Adresse
</label>

<input
type="text"
name="address"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Image
</label>

<input
type="file"
name="image"
class="form-control"
required>

</div>

<button
type="submit"
name="submit"
class="btn btn-success">

Ajouter le restaurant

</button>

</form>

</div>

</div>

</div>

</body>

</html>
