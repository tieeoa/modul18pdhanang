<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// whitelist berdasarkan level
if ($_SESSION['level'] == 'admin') {
    $allowed = ['dashboard', 'user', 'berita'];
} else {
    $allowed = ['dashboard', 'berita'];
}

if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}

include 'templates/header.php';
include 'templates/sidebar.php';
?>

<div class="main">
    <div class="content">
        <?php include "pages/$page.php"; ?>
    </div>
    <?php include 'templates/footer.php'; ?>
</div>