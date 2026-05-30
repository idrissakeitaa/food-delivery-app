<?php

include("../config/database.php");

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($check) > 0)
    {
        die("Cet email existe déjà.");
    }

    $sql = "INSERT INTO users(fullname,email,password)
            VALUES('$fullname','$email','$password')";

    if(mysqli_query($conn,$sql))
    {
        echo "Inscription réussie";
    }
    else
    {
        echo "Erreur : " . mysqli_error($conn);
    }
}
?>