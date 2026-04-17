<?php
require 'Config/config.php';
try {
    $pdo->exec("ALTER TABLE club_members ADD COLUMN statut ENUM('en_attente', 'accepte', 'refuse') DEFAULT 'en_attente'");
    echo "Success\n";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
