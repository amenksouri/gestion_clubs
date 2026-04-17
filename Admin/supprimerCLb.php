<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../Auth/login.php");
    exit();
}

$id = $_GET['id'];

$pdo->prepare("DELETE FROM clubs WHERE id=?")->execute([$id]);

header("Location: listeclubs.php");
exit();