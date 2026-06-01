<?php

include("../config/database.php");

$restaurants =
mysqli_query($conn,"SELECT * FROM restaurants");

if(isset($_POST['submit']))
{

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$restaurant_id = $_POST['restaurant_id'];

$image = $_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"../uploads/foods/".$image
);

mysqli_query(
$conn,
"INSERT INTO foods(
restaurant_id,
name,
description,
price,
image
)
VALUES(
'$restaurant_id',
'$name',
'$description',
'$price',
'$image'
)"
);

header("Location: foods.php");
exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Ajouter un Plat</h2>
<a href="foods.php"
class="btn btn-secondary mb-3">

⬅ Retour

</a>

<form method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Restaurant</label>

<select
name="restaurant_id"
class="form-control">

<?php while($r=mysqli_fetch_assoc($restaurants)) { ?>

<option value="<?php echo $r['id']; ?>">

<?php echo $r['name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Nom</label>

<input
type="text"
name="name"
class="form-control">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Prix</label>

<input
type="number"
step="0.01"
name="price"
class="form-control">

</div>

<div class="mb-3">

<label>Image</label>

<input
type="file"
name="image"
class="form-control">

</div>

<button
name="submit"
class="btn btn-success">

Ajouter

</button>

</form>

</div>

</body>

</html>