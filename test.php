<?php
require 'Config/config.php';
$sql="SELECT e.id, e.titre, e.description, e.date_debut, e.date_fin, e.lieu, e.created_at, e.updated_at, GROUP_CONCAT(c.nom SEPARATOR ', ') AS clubs_associes FROM events e LEFT JOIN event_clubs ec ON e.id = ec.event_id LEFT JOIN clubs c ON ec.club_id = c.id GROUP BY e.id, e.titre, e.description, e.date_debut, e.date_fin, e.lieu, e.created_at, e.updated_at ORDER BY e.date_debut ASC";
try {
    var_dump($pdo->query($sql)->fetchAll());
} catch(Exception $e) {
    echo $e->getMessage();
}
