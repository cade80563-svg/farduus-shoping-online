
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<h1>Welcome to Farduus Shop!</h1>

<p>
Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
</p>

<a href="logout.php">Logout</a>
