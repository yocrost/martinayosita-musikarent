<?php
session_start();

$timeout = 1000000;
$current_time = time();
$nama = $_SESSION['admin_name'];

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
if (isset($_SESSION['last_activity'])) {
    if ($current_time - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();
        header("Location ../login.php?timeout=1");
        exit;
    }
}
$_SESSION['last_activity'] = $current_time;
?>