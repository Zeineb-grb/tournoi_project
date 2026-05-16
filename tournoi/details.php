<?php

include("../config/db.php");

$id = $_GET['id'];

$sql = "SELECT * FROM tournois WHERE id=$id";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

?>

<h1>
    <?php echo $row['nom']; ?>
</h1>

<img
src="../uploads/<?php echo $row['logo']; ?>"
width="300">

<p>
    <?php echo $row['description']; ?>
</p>

<p>
    Date début:
    <?php echo $row['date_debut']; ?>
</p>

<p>
    Date fin:
    <?php echo $row['date_fin']; ?>
</p>