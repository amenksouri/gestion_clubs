<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../Auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer les clubs dont l'utilisateur est responsable
$stmt = $pdo->prepare("SELECT id, nom FROM clubs WHERE responsable_id = ?");
$stmt->execute([$user_id]);
$mes_clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($mes_clubs) == 0) {
    // Si l'utilisateur n'est responsable d'aucun club, il ne peut pas créer d'événement
    header("Location: mes_clubs.php");
    exit();
}

$message = '';
$selected_club_id = $_GET['club_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $lieu = $_POST['lieu'];
    $club_id = $_POST['club_id'];

    // Vérifier que le club appartient bien à l'utilisateur
    $valid_club = false;
    foreach ($mes_clubs as $club) {
        if ($club['id'] == $club_id) {
            $valid_club = true;
            break;
        }
    }

    if ($valid_club) {
        // Insertion de l'événement
        $stmt_evt = $pdo->prepare("INSERT INTO events (titre, description, date_debut, date_fin, lieu) VALUES (?, ?, ?, ?, ?)");
        $stmt_evt->execute([$titre, $description, $date_debut, $date_fin, $lieu]);
        
        $event_id = $pdo->lastInsertId();

        // Lier l'événement au club
        $stmt_link = $pdo->prepare("INSERT INTO event_clubs (event_id, club_id) VALUES (?, ?)");
        $stmt_link->execute([$event_id, $club_id]);

        header("Location: mes_clubs.php?event_added=1");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Erreur : vous n'êtes pas autorisé à créer un événement pour ce club.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Événement</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #fdf4f9, #e9d5ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .form-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 40px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .form-control, .form-select {
            border-radius: 15px;
            padding: 12px;
            border: 2px solid #eee;
        }
        .form-control:focus, .form-select:focus {
            border-color: #a855f7;
            box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.1);
        }
        .btn-submit {
            background: linear-gradient(135deg, #a855f7, #ec4899);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 10px 25px rgba(168,85,247,0.3);
            transition: 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(236,72,153,0.4);
        }
    </style>
</head>
<body>

<div class="form-card">
    <h2 class="fw-bold text-center mb-4" style="color: #6d28d9;">Créer un Événement</h2>
    <?= $message ?>
    
    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-bold">Club Organisateur</label>
            <select name="club_id" class="form-select" required>
                <?php foreach($mes_clubs as $club): ?>
                    <option value="<?= $club['id'] ?>" <?= ($club['id'] == $selected_club_id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($club['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">Titre de l'événement</label>
            <input type="text" name="titre" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Date de début</label>
                <input type="datetime-local" name="date_debut" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Date de fin</label>
                <input type="datetime-local" name="date_fin" class="form-control" required>
            </div>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-bold">Lieu</label>
            <input type="text" name="lieu" class="form-control" required>
        </div>
        
        <button type="submit" class="btn-submit">Créer l'événement</button>
        <div class="text-center mt-3">
            <a href="mes_clubs.php" class="text-muted text-decoration-none fw-bold">Annuler</a>
        </div>
    </form>
</div>

</body>
</html>
