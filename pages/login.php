<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Connexion - Biba & Mina Food</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<style>

.login-page{

height:100vh;

background:
linear-gradient(
rgba(0,0,0,.55),
rgba(0,0,0,.55)
),
url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1600');

background-size:cover;
background-position:center;

display:flex;
justify-content:center;
align-items:center;

}

.login-card{

width:450px;

background:white;

padding:40px;

border-radius:25px;

box-shadow:0 20px 40px rgba(0,0,0,.20);

}

</style>

</head>

<body class="login-page">

<div class="login-card">

<h1 class="text-center mb-3">
🍔 Biba & Mina Food
</h1>

<h4 class="text-center mb-4">
Connexion
</h4>

<form action="../api/login.php" method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Mot de passe</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
class="btn btn-success w-100">

<i class="bi bi-box-arrow-in-right"></i>

Se connecter

</button>

</form>

</div>

</body>

</html>