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
<html>

<head>

<title>Modifier Restaurant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Modifier Restaurant</h2>

<a href="restaurants.php"
class="btn btn-secondary mb-3">

⬅ Retour

</a>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Nom</label>

<input
type="text"
name="name"
value="<?php echo $restaurant['name']; ?>"
class="form-control">

</div>

<div class="mb-3">

<label>Adresse</label>

<input
type="text"
name="address"
value="<?php echo $restaurant['address']; ?>"
class="form-control">

</div>

<div class="mb-3">

<label>Nouvelle image</label>

<input
type="file"
name="image"
class="form-control">

</div>

<button
name="submit"
class="btn btn-success">

Enregistrer

</button>

</form>

</div>

</body>

</html>