<?php
session_start();
include("config/db.php");
$sql = "SELECT * FROM tournois";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tournoi Project</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <span class="logo">🏆 TournoiPro</span>
    <div>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="profile.php">👤 <?php echo $_SESSION['user']; ?></a>
            <a href="auth/logout.php">Logout</a>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="tournoi/list_tournois.php">Admin</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="auth/login.php">Login</a>
            <a href="auth/register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <h1>Tournois Disponibles</h1>
    <div class="cards">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
            <img src="uploads/<?php echo $row['logo']; ?>">
            <h2><?php echo $row['nom']; ?></h2>
            <p><?php echo $row['description']; ?></p>
            <p>📅 <?php echo $row['date_debut']; ?> → <?php echo $row['date_fin']; ?></p>
            <a href="tournoi/details.php?id=<?php echo $row['id']; ?>">Voir détails</a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>