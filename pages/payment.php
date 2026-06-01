<?php

session_start();
include("../config/database.php");

$order_id = $_GET['order_id'];

$sql = "SELECT * FROM orders WHERE id = $order_id";
$result = mysqli_query($conn,$sql);
$order = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Paiement</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">
</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
Paiement de la commande
</div>

<div class="card-body">

<h3>Total : <?php echo $order['total_price']; ?> DT</h3>

<form action="../api/process_payment.php" method="POST">

<input type="hidden" name="order_id"
value="<?php echo $order['id']; ?>">

<div class="mb-3">

<label>Méthode de paiement</label>

<select name="payment_method"
class="form-control">

<option value="Carte bancaire">
Carte bancaire
</option>

<option value="Paiement à la livraison">
Paiement à la livraison
</option>

</select>

</div>

<button class="btn btn-success">
Payer
</button>

</form>

</div>

</div>

</div>

</body>
</html>