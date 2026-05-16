<?php
include("../config/auth_admin.php");

include("../config/db.php");

$id = $_GET['id'];

$sql = "SELECT * FROM tournois WHERE id=$id";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

if(isset($_POST['update'])){

    $nom = $_POST['nom'];

    $description = $_POST['description'];

    $date_debut = $_POST['date_debut'];

    $date_fin = $_POST['date_fin'];

    $update = "UPDATE tournois SET

    nom='$nom',
    description='$description',
    date_debut='$date_debut',
    date_fin='$date_fin'

    WHERE id=$id";

    if($conn->query($update)){

        echo "Tournoi modifié";

    }else{

        echo "Erreur";
    }

}

?>

<form method="POST">

    <input
    type="text"
    name="nom"
    value="<?php echo $row['nom']; ?>">

    <br><br>

    <textarea name="description"><?php
    echo $row['description'];
    ?></textarea>

    <br><br>

    <input
    type="date"
    name="date_debut"
    value="<?php echo $row['date_debut']; ?>">

    <br><br>

    <input
    type="date"
    name="date_fin"
    value="<?php echo $row['date_fin']; ?>">

    <br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>