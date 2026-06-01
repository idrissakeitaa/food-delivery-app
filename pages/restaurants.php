<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("../config/database.php");

$sql = "SELECT * FROM restaurants";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Restaurants</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">
Nos Restaurants
</h2>

<div class="row">

<?php while($restaurant = mysqli_fetch_assoc($result)) { ?>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h4>
<?php echo $restaurant['name']; ?>
</h4>

<p>
<?php echo $restaurant['address']; ?>
</p>

<a href="restaurant_details.php?id=<?php echo $restaurant['id']; ?>"
class="btn btn-primary">
Voir les plats
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>