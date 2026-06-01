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
<html>

<head>

<title>Ajouter Restaurant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Ajouter un Restaurant</h2>

<a href="restaurants.php"
class="btn btn-secondary mb-3">

⬅ Retour

</a>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Nom</label>

<input type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Adresse</label>

<input
type="text"
name="address"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Image du restaurant</label>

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

Ajouter

</button>

</form>

</div>

</body>

</html>