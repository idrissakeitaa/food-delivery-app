<?php

session_start();
include("../config/database.php");

$order_id = $_GET['order_id'];

$order = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM orders WHERE id=$order_id"
)
);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Paiement</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<div class="card shadow-lg p-5">

<h1 class="text-center mb-4">
💳 Paiement Sécurisé
</h1>

<h2 class="text-center text-success mb-4">
<?php echo $order['total_price']; ?> DT
</h2>

<form action="../api/process_payment.php" method="POST">

<input type="hidden"
name="order_id"
value="<?php echo $order['id']; ?>">

<div class="mb-4">

<label class="form-label">
Méthode de paiement
</label>

<select
name="payment_method"
class="form-control">

<option value="Carte bancaire">
💳 Carte bancaire
</option>

<option value="Paiement à la livraison">
💵 Paiement à la livraison
</option>

</select>

</div>

<button class="btn btn-success btn-lg w-100">

Confirmer le paiement

</button>

</form>

</div>

</div>

</body>

</html>
