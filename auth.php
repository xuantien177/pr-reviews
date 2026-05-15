<?php
require_once 'db.php';

session_start();

$db = new DB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    $account = $db->findUser($user, $pass);

    if ($account) {
        $_SESSION['user'] = $account['username'];
        $_SESSION['role'] = $account['role'];

        header('Location: dashboard.php?page=profile');
        exit;
    }

    echo 'Login failed';
}
