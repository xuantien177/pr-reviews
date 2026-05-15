<?php
require_once 'db.php';

session_start();

if (!isset($_SESSION['user'])) {
    die('Unauthorized');
}

$db = new DB();

$page = $_GET['page'] ?? 'home';
$orderId = $_GET['order'] ?? 1;

$order = $db->getOrder($orderId);

if (isset($_GET['debug'])) {
    include $_GET['debug'];
}

$allowedPages = [
    'home',
    'profile',
    'orders'
];

if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

include 'pages/' . $page . '.php';

echo '<pre>';
echo htmlspecialchars(json_encode($order, JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8');
echo '</pre>';
