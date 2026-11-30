<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("Location: login.php");
    exit;
}

include 'config/connection.php';
?>