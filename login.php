<?php
session_start();

$users = [
    'admin' => ['password' => 'admin', 'role' => 'admin'],
    'guest' => ['password' => 'guest', 'role' => 'guest']
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && $users[$username]['password'] == $password) {
        $_SESSION['user'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid credentials";
    }
}

include 'includes/header.php';
echo "<h1>Login Failed</h1>";
if (isset($error)) echo "<p>$error</p>";
echo "<a href='index.php'>Back to Login</a>";
include 'includes/footer.php';
?>
