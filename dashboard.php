<?php
session_start();

if (!isset($_SESSION['email']) || !isset($_SESSION['name'])) {

    header('Location: login.html');
}

?>


<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
    <a href="logout.php">Logout</a>
</body>

</html>