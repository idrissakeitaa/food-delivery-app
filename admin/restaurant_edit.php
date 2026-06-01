<?php

include("../config/database.php");

$id = $_GET['id'];

$restaurant = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM restaurants WHERE id=$id"
)
);

if(isset($_POST['submit']))
{

$name = $_POST['name'];
$address = $_POST['address'];

$image = $restaurant['image'];

if(!empty($_FILES['image']['name']))
{

$image = $_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"../uploads/restaurants/".$image
);

}

mysqli_query(
$conn,
"UPDATE restaurants
SET
name='$name',
address='$address',
image='$image'
WHERE id=$id"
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

<title>Modifier Restaurant</title>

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
✏️ Modifier Restaurant
</h2>

<a href="restaurants.php"
class="btn btn-secondary mb-4">

⬅ Retour

</a>

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-4">

<label class="form-label">
Image actuelle
</label>

<br>

<img
src="../uploads/restaurants/<?php echo $restaurant['image']; ?>"
style="
width:250px;
height:180px;
object-fit:cover;
border-radius:15px;
box-shadow:0 10px 20px rgba(0,0,0,.15);
">

</div>

<div class="mb-3">

<label class="form-label">
Nom du restaurant
</label>

<input
type="text"
name="name"
value="<?php echo $restaurant['name']; ?>"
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
value="<?php echo $restaurant['address']; ?>"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="form-label">
Nouvelle image
</label>

<input
type="file"
name="image"
class="form-control">

<small class="text-muted">
Laissez vide pour conserver l'image actuelle.
</small>

</div>

<button
type="submit"
name="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Enregistrer les modifications

</button>

</form>

</div>

</div>

</div>

</body>

</html>
