<?php
session_start();

// Get username before destroying session
$username = $_SESSION['user'] ?? null;

// If remember me was used, remove the token
if ($username && isset($_COOKIE['remember_token'])) {
    // Load users
    $users = [];
    if (file_exists('users.json')) {
        $json = file_get_contents('users.json');
        $users = json_decode($json, true) ?? [];
    }
    
    // Remove remember token from user data
    if (isset($users[$username])) {
        unset($users[$username]['remember_token']);
        file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
    }
    
    // Delete the cookie
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
}

// Clear session
$_SESSION = [];

// Destroy session
session_destroy();

// Redirect to login
header('Location: login.php');
exit;
