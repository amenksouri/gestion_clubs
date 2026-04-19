<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../Auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $pdo->prepare("DELETE FROM events WHERE id=?")->execute([$id]);
}

header("Location: liste_events.php");
exit();
?>
