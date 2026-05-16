<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit();
}

// Récupérer infos user
$username = $_SESSION['user'];
$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Modifier profil
if(isset($_POST['update'])){
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];

    // Upload photo
    if($_FILES['photo']['name'] != ''){
        $photo = $_FILES['photo']['name'];
        $tmp = $_FILES['photo']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$photo);
    } else {
        $photo = $user['photo'];
    }

    $sql = "UPDATE users SET username='$new_username',
            email='$new_email', photo='$photo'
            WHERE username='$username'";

    if($conn->query($sql)){
        $_SESSION['user'] = $new_username;
        echo "Profil mis à jour!";
    }
}
?>

<h1>Mon Profil</h1>

<!-- Photo actuelle -->
<img src="uploads/<?php echo $user['photo']; ?>" width="100">

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="username"
    value="<?php echo $user['username']; ?>">

    <br><br>

    <input type="email" name="email"
    value="<?php echo $user['email']; ?>">

    <br><br>

    <input type="file" name="photo">

    <br><br>

    <button type="submit" name="update">
        Mettre à jour
    </button>

</form>