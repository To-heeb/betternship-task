<?php
include('helper.php');
sessionCheck();

if (isset($_SESSION['email']) && isset($_SESSION['name'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.html?error=Invalid+request");
    exit;
}

if ((empty($_POST['email']) || empty($_POST['username']) || empty($_POST['password']))) {
    header("Location: register.html?error=All+fields+are+required");
    exit;
}


if (
    $_POST &&
    $_POST['username'] &&
    $_POST['email'] &&
    $_POST['password']
) {
    // validate email email fidil here 
    // hash password
    //store user in file

    $userName = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.html?error=Invalid+email+address");
        exit;
    }

    // var_dump($_POST);
    $newUser = json_encode([
        'name' => $userName,
        'email' => $email,
        'password' => hashPassword($password),
        'created_at' => date('c')
    ]);

    // Load existing users
    $users = [];
    if (file_exists('users.json')) {
        $json = file_get_contents('users.json');
        $decoded = json_decode($json, true);
        if (is_array($decoded)) {
            $users = $decoded;
        }
    }

    // Check for duplicate email
    foreach ($users as $u) {
        if ($u['email'] === $email) {
            header("Location: register.html?error=Email+already+exists");
            exit;
        }
    }

    // Add new user
    $users[] = [
        'name' => $userName,
        'email' => $email,
        'password' => hashPassword($password),
        'created_at' => date('c')
    ];

    // Save users
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);


    session_start();

    $_SESSION['name'] = $userName;
    $_SESSION['email'] = $email;
    // start session for user and redirect to dashboard

    header("Location: dashboard.php", true);
    exit;
}

header("Location: register.html", true);
exit;
