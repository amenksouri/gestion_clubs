<?php
session_start();
require '../Config/config.php';

// Authentication check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../Auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: liste_events.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: liste_events.php");
    exit();
}

$clubs = $pdo->query("SELECT id, nom FROM clubs")->fetchAll();

// Get currently selected clubs
$stmtEc = $pdo->prepare("SELECT club_id FROM event_clubs WHERE event_id=?");
$stmtEc->execute([$id]);
$current_clubs = $stmtEc->fetchAll(PDO::FETCH_COLUMN);

if (isset($_POST['update'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $lieu = $_POST['lieu'];
    $selected_clubs = $_POST['clubs'] ?? [];

    $pdo->beginTransaction();
    try {
        $stmtUpdate = $pdo->prepare("
            UPDATE events 
            SET titre=?, description=?, date_debut=?, date_fin=?, lieu=?
            WHERE id=?
        ");
        $stmtUpdate->execute([$titre, $description, $date_debut, $date_fin, $lieu, $id]);

        // Delete existing mappings
        $stmtDel = $pdo->prepare("DELETE FROM event_clubs WHERE event_id=?");
        $stmtDel->execute([$id]);

        // Insert new mappings
        if (!empty($selected_clubs)) {
            $stmtClub = $pdo->prepare("INSERT INTO event_clubs (event_id, club_id) VALUES (?, ?)");
            foreach ($selected_clubs as $club_id) {
                $stmtClub->execute([$id, $club_id]);
            }
        }

        $pdo->commit();
        header("Location: liste_events.php");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la modification: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Événement - ClubSphere Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-accent: #6C63FF;
            --secondary-accent: #FF6584;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.6);
            --text-dark: #2A2D34;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fafafe;
            min-height: 100vh;
            background-image: radial-gradient(circle at top right, rgba(108, 99, 255, 0.1), transparent),
                              radial-gradient(circle at bottom left, rgba(255, 101, 132, 0.1), transparent);
            display: flex;
            flex-direction: column;
        }

        .navbar-admin {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            padding: 15px 40px;
        }

        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .form-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 600px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-accent);
            margin-bottom: 10px;
        }

        .form-control {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #eee;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.1);
        }

        .btn-update {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 10px 20px rgba(108, 99, 255, 0.2);
            transition: all 0.3s;
        }

        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(108, 99, 255, 0.3);
            color: white;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .club-checkboxes {
            max-height: 150px;
            overflow-y: auto;
            border: 2px solid #eee;
            border-radius: 15px;
            padding: 15px;
            background: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-admin">
    <div class="container-fluid">
        <a href="Acceuil_Admin.php" class="logo"><i class="fa-solid fa-shapes"></i> ClubSphere Admin</a>
        <a href="liste_events.php" class="btn btn-outline-secondary btn-sm rounded-pill">Annuler</a>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <h2 class="fw-bold text-center mb-4">Modifier l'Événement</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Titre de l'événement</label>
                <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($event['titre']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($event['description']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date et heure de début</label>
                    <input type="datetime-local" name="date_debut" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($event['date_debut'])) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date et heure de fin</label>
                    <input type="datetime-local" name="date_fin" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($event['date_fin'])) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Lieu</label>
                <input type="text" name="lieu" class="form-control" value="<?= htmlspecialchars($event['lieu']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Clubs organisateurs</label>
                <div class="club-checkboxes custom-scrollbar">
                    <?php foreach($clubs as $club): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="clubs[]" value="<?= $club['id'] ?>" id="club_<?= $club['id'] ?>" <?= in_array($club['id'], $current_clubs) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="club_<?= $club['id'] ?>">
                                <?= htmlspecialchars($club['nom']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" name="update" class="btn-update">
                <i class="fa-solid fa-save me-2"></i> Enregistrer les modifications
            </button>
        </form>
    </div>
</div>

</body>
</html>
