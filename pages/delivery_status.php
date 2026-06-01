<?php

session_start();
include("../config/database.php");

$order_id = $_GET['order_id'];

$sql = "
SELECT *
FROM deliveries
WHERE order_id = $order_id
";

$result = mysqli_query($conn,$sql);

$delivery = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Livraison</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
Suivi Livraison
</div>

<div class="card-body">

<h3>
Livreur :
<?php echo $delivery['delivery_person']; ?>
</h3>

<h4>
Statut :
<?php echo $delivery['status']; ?>
</h4>

<div class="alert alert-success">

Événement déclenché :

<strong>
order_created → delivery_created
</strong>

</div>

</div>

</div>

</div>

</body>

</html>