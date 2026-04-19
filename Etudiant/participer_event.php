<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../Auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: ../Avis/events.php");
    exit();
}

$event_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify event exists
$stmt = $pdo->prepare("SELECT id FROM events WHERE id = ?");
$stmt->execute([$event_id]);
if (!$stmt->fetch()) {
    header("Location: ../Avis/events.php");
    exit();
}

// Verify user is an accepted member of at least one club hosting the event
$stmtCheck = $pdo->prepare("
    SELECT 1 
    FROM event_clubs ec 
    JOIN club_members cm ON ec.club_id = cm.club_id 
    WHERE ec.event_id = ? AND cm.user_id = ? AND cm.statut = 'accepte'
");
$stmtCheck->execute([$event_id, $user_id]);

if ($stmtCheck->fetch()) {
    // Check if not already enrolled
    $stmtEnrolled = $pdo->prepare("SELECT id FROM event_participants WHERE event_id = ? AND user_id = ?");
    $stmtEnrolled->execute([$event_id, $user_id]);
    
    if (!$stmtEnrolled->fetch()) {
        // Insert enrollment
        $stmtInsert = $pdo->prepare("INSERT INTO event_participants (event_id, user_id, date_inscription) VALUES (?, ?, CURRENT_DATE())");
        $stmtInsert->execute([$event_id, $user_id]);
    }
}

header("Location: ../Avis/events.php");
exit();
?>
