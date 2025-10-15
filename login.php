<?php

include('helper.php');
// var_dump($_SESSION['name'], $_SESSION['name']);
// exit;
sessionCheck();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.html?error=Invalid+request");
    exit;
}


if (empty($_POST['email']) || empty($_POST['password'])) {
    header("Location: login.html?error=All+fields+are+required");
    exit;
}

if (
    $_POST &&
    $_POST['email'] &&
    $_POST['password']
) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: login.html?error=Invalid+login+details");
        exit;
    }

    // Load users
    if (!file_exists('users.json')) {
        header("Location: login.html?error=No+registered+users+found");
        exit;
    }

    $users = json_decode(file_get_contents('users.json'), true);

    if (!is_array($users)) {
        header("Location: login.html?error=User+data+is+corrupted");
        exit;
    }

    // Find user by email
    $foundUser = null;
    foreach ($users as $user) {
        if (isset($user['email']) && $user['email'] === $email) {
            $foundUser = $user;
            break;
        }
    }

    if (!$foundUser) {
        header("Location: login.html?error=Invalid+email+or+password");
        exit;
    }


    // Verify password
    if (!verifyPassword($password, $foundUser['password'])) {
        header("Location: login.html?error=Invalid+email+or+password");
        exit;
    }

    // start session and redirect
    $_SESSION['name'] = $foundUser['name'];
    $_SESSION['email'] = $foundUser['email'];

    header("Location: dashboard.php");
    exit;
}



header("Location: login.html", true);
exit;
