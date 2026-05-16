<?php

session_start();

include("../config/db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['role'];  // ← زيد هذا

            // ← Admin → dashboard, User → home
            if($user['role'] == 'admin'){
                header("Location: ../dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit();

        }else{
            echo "Password incorrect";
        }

    }else{
        echo "User not found";
    }
}

?>

<form method="POST">

    <input type="email" name="email" placeholder="Email">

    <br><br>

    <input type="password" name="password" placeholder="Password">

    <br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>