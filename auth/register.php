<?php

include("../config/db.php");

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(username,email,password)
            VALUES('$username','$email','$password')";

    if($conn->query($sql)){
        echo "Compte créé";
    }else{
        echo "Erreur";
    }
}

?>

<form method="POST">

    <input type="text" name="username" placeholder="Username">

    <br><br>

    <input type="email" name="email" placeholder="Email">

    <br><br>

    <input type="password" name="password" placeholder="Password">

    <br><br>

    <button type="submit" name="register">
        Register
    </button>

</form>