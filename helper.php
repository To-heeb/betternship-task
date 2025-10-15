<?php


function hashPassword(string $password)
{
    $salt = "hackers_not_allowed";
    $saltedPassword = $password . $salt;
    $hashedPassword = password_hash($saltedPassword, PASSWORD_BCRYPT);
    return $hashedPassword;
}


function verifyPassword($password, $hashed): bool
{
    $salt = "hackers_not_allowed";
    $saltedPassword = $password . $salt;
    return password_verify($saltedPassword, $hashed);
}



function sessionCheck()
{
    session_start();
    if (isset($_SESSION['email']) && isset($_SESSION['name'])) {
        header('Location: dashboard.php');
        exit;
    }
}
