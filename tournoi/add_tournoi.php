<?php

include("../config/auth_admin.php");


include("../config/db.php");

if(isset($_POST['add'])){

    $nom = $_POST['nom'];

    $description = $_POST['description'];

    $date_debut = $_POST['date_debut'];

    $date_fin = $_POST['date_fin'];

    $logo = $_FILES['logo']['name'];

    $tmp = $_FILES['logo']['tmp_name'];

    move_uploaded_file($tmp,"../uploads/".$logo);

    $sql = "INSERT INTO tournois
    (nom,description,date_debut,date_fin,logo)

    VALUES

    ('$nom','$description',
    '$date_debut','$date_fin','$logo')";

    if($conn->query($sql)){

        echo "Tournoi ajouté";

    }else{

        echo "Erreur";
    }

}

?>

<form method="POST" enctype="multipart/form-data">

    <input type="text"
    name="nom"
    placeholder="Nom tournoi">

    <br><br>

    <textarea
    name="description"
    placeholder="Description">
    </textarea>

    <br><br>

    <input type="date" name="date_debut">

    <br><br>

    <input type="date" name="date_fin">

    <br><br>

    <input type="file" name="logo">

    <br><br>

    <button type="submit" name="add">
        Ajouter
    </button>

</form>