<?php
include("../config/auth_admin.php");
include("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM tournois WHERE id=$id";

if($conn->query($sql)){

    header("Location: list_tournois.php");

}else{

    echo "Erreur";

}

?>