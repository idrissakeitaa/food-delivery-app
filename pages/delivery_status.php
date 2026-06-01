<?php

session_start();
include("../config/database.php");

$order_id = $_GET['order_id'];

$delivery = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM deliveries
WHERE order_id=$order_id"
)
);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Suivi Livraison</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<div class="card shadow-lg p-5">

<h1 class="mb-4">
🚚 Suivi Livraison
</h1>

<h3>
👤 Livreur :
<?php echo $delivery['delivery_person']; ?>
</h3>

<hr>

<?php

$status = $delivery['status'];

if($status=="assigned")
{
echo "<div class='alert alert-warning'>🟡 Livreur assigné</div>";
}
elseif($status=="on_the_way")
{
echo "<div class='alert alert-primary'>🔵 En route</div>";
}
else
{
echo "<div class='alert alert-success'>🟢 Livraison terminée</div>";
}

?>

<div class="alert alert-success mt-4">

Événement SOA :

<strong>

order_created → delivery_created

</strong>

</div>

</div>

</div>

</body>

</html>
