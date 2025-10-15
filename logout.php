<?php
session_start();

if (
    !empty($_SESSION['name']) &&
    !empty($_SESSION['email'])
) {
    session_unset();
    session_destroy();
}

header("Location: login.html?error=You+have+been+logged+out");
exit;
