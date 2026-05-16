<?php
include("config/auth_admin.php"); 
session_start();

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit();
}

?>

<h1>Welcome <?php echo $_SESSION['user']; ?></h1>

<a href="auth/logout.php">Logout</a>