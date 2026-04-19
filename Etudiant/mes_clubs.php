<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../Auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get clubs where the user is the responsible
$stmt = $pdo->prepare("SELECT * FROM clubs WHERE responsable_id = ?");
$stmt->execute([$user_id]);
$mes_clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Clubs - ClubSphere</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-pastel: #fdf4f9;
            --primary-accent: #a855f7;
            --secondary-accent: #f472b6;
            --text-dark: #374151;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.8);
        }
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, var(--bg-pastel), #e9d5ff);
            min-height: 100vh;
            color: var(--text-dark);
            padding: 40px 20px;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(20px);
            padding: 15px 40px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.03);
            margin-bottom: 40px;
        }
        .logo {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .nav-link { color: var(--text-dark); font-weight: 600; text-decoration: none; margin-left: 20px; transition: 0.3s; }
        .nav-link:hover { color: var(--primary-accent); }
        .page-container {
            max-width: 1000px;
            margin: auto;
            background: var(--glass-bg);
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .club-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .club-info h4 { margin: 0; font-weight: 700; color: var(--primary-accent); }
        .club-info p { margin: 5px 0 0; color: #6b7280; font-size: 0.9rem; }
        .btn-action {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(168,85,247,0.4);
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <nav class="navbar d-flex justify-content-between align-items-center">
        <a href="etudiant.php" class="logo"><i class="fa-solid fa-shapes"></i> ClubSphere</a>
        <div>
            <a href="etudiant.php" class="nav-link"><i class="fa-solid fa-house"></i> Accueil</a>
            <a href="../profil/profil.php" class="nav-link"><i class="fa-regular fa-user"></i> Mon Profil</a>
        </div>
    </nav>

    <div class="page-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="fa-solid fa-star text-warning"></i> Mes Clubs gérés</h2>
            <a href="ajouter_event.php" class="btn-action"><i class="fa-solid fa-calendar-plus"></i> Créer un événement</a>
        </div>

        <?php if(isset($_GET['event_added'])): ?>
            <div class="alert alert-success">✅ Événement créé avec succès !</div>
        <?php endif; ?>

        <?php if (count($mes_clubs) > 0): ?>
            <?php foreach($mes_clubs as $club): ?>
                <div class="club-card">
                    <div class="club-info">
                        <h4><?= htmlspecialchars($club['nom']) ?></h4>
                        <p><?= htmlspecialchars(substr($club['description'], 0, 100)) ?>...</p>
                    </div>
                    <div>
                        <a href="ajouter_event.php?club_id=<?= $club['id'] ?>" class="btn-action" style="background: linear-gradient(135deg, #34d399, #10b981);"><i class="fa-solid fa-plus"></i> Événement</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-face-frown fs-1 text-muted mb-3"></i>
                <p class="fs-5 text-muted">Vous n'êtes responsable d'aucun club pour le moment.</p>
                <a href="../Admin/ajouterCLB.php" class="btn-action mt-3">Créer un club</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
