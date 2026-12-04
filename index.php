<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: login.php");
    exit;
}

if ($_SESSION['role'] === 'admin') {
    header("location: admin/dashboard.php");
} else {
    header("location: user/homepage.php");
}
exit;
?>
