<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Accueil</title>
</head>
<body>

<h1>Bienvenue <?php echo $_SESSION['fullname']; ?></h1>

<p>Vous êtes connecté.</p>

<a href="../api/logout.php">Déconnexion</a>

</body>
</html>