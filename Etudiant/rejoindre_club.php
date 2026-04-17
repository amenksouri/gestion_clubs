<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../Auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: ../Admin/listeclubs.php");
    exit();
}

$club_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if club exists
$stmt = $pdo->prepare("SELECT id FROM clubs WHERE id = ?");
$stmt->execute([$club_id]);
if (!$stmt->fetch()) {
    header("Location: ../Admin/listeclubs.php");
    exit();
}

// Check if already a member or pending
$stmt = $pdo->prepare("SELECT id, statut FROM club_members WHERE club_id = ? AND user_id = ?");
$stmt->execute([$club_id, $user_id]);
$row = $stmt->fetch();

if (!$row) {
    // Add member as pending
    $stmt = $pdo->prepare("INSERT INTO club_members (club_id, user_id, statut, date_adhesion) VALUES (?, ?, 'en_attente', CURRENT_DATE())");
    $stmt->execute([$club_id, $user_id]);
} elseif ($row['statut'] === 'refuse') {
    // Re-apply
    $stmt = $pdo->prepare("UPDATE club_members SET statut = 'en_attente', date_adhesion = CURRENT_DATE() WHERE id = ?");
    $stmt->execute([$row['id']]);
}

// Redirect back to list
header("Location: ../Admin/listeclubs.php");
exit();
?>
