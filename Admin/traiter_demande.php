<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../Auth/login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action']; // 'accepte' or 'refuse'

    if (in_array($action, ['accepte', 'refuse'])) {
        $stmt = $pdo->prepare("UPDATE club_members SET statut = ? WHERE id = ?");
        $stmt->execute([$action, $id]);
    }
}

header("Location: Acceuil_Admin.php#demandes");
exit();
?>
