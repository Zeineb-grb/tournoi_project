<?php
include("../config/auth_admin.php");
include("../config/db.php");

$sql = "SELECT * FROM tournois";

$result = $conn->query($sql);

?>

<h1>Liste des Tournois</h1>

<?php

while($row = $result->fetch_assoc()){

?>

<div style="border:1px solid black;
padding:20px;
margin:20px;">

    <img
    src="../uploads/<?php echo $row['logo']; ?>"
    width="150">

    <h2>
        <?php echo $row['nom']; ?>
    </h2>

    <p>
        <?php echo $row['description']; ?>
    </p>

    <p>
        Début:
        <?php echo $row['date_debut']; ?>
    </p>

    <p>
        Fin:
        <?php echo $row['date_fin']; ?>
    </p>

   <a href="edit_tournoi.php?id=<?php echo $row['id']; ?>">
    Edit
  </a> 
<br><br>

<a href="delete_tournoi.php?id=<?php echo $row['id']; ?>">
    Delete
</a>
</div>

<?php

}

?>