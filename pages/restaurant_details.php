<?php

session_start();

include("../config/database.php");

$restaurant_id = $_GET['id'];

$sql = "SELECT * FROM foods WHERE restaurant_id = $restaurant_id";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Plats</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">
Liste des plats
</h2>

<div class="row">

<?php while($food = mysqli_fetch_assoc($result)) { ?>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body">

<h5>
<?php echo $food['name']; ?>
</h5>

<p>
<?php echo $food['description']; ?>
</p>

<h4>
<?php echo $food['price']; ?> DT
</h4>

<a
href="../api/add_to_cart.php?food_id=<?php echo $food['id']; ?>"
class="btn btn-success">
Ajouter au panier
</a>
</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>