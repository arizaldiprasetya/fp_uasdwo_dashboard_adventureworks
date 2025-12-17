<?php
session_start();
require_once 'config.php';

/* ===============================
   CEK LOGIN
================================ */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

/* ===============================
   ROUTING PAGE
================================ */
$page = $_GET['page'] ?? 'dashboard';

$allowed_pages = [
    'dashboard',
    'dashboard1',
    'dashboard2',
    'dashboard3',
    'charts'
];

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}

/* ===============================
   LOAD TEMPLATE
================================ */
include BASE_PATH . '/partials/header.php';
include BASE_PATH . '/partials/sidebar.php';
include BASE_PATH . '/partials/topbar.php';

include BASE_PATH . '/pages/' . $page . '.php';

include BASE_PATH . '/partials/footer.php';
include BASE_PATH . '/partials/script.php';
