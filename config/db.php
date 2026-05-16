<?php

$conn = new mysqli("localhost","root","","tournoi_db");

if($conn->connect_error){
    die("Connection failed");
}

echo "Connexion réussie";

?>