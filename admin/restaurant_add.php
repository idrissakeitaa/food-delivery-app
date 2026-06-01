<?php
include("../config/database.php");

if(isset($_POST['submit']))
{

$name = $_POST['name'];
$address = $_POST['address'];

mysqli_query(
$conn,
"INSERT INTO restaurants(name,address)
VALUES('$name','$address')"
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

<form method="POST">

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