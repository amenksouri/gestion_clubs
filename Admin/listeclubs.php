<?php
session_start();
require '../Config/config.php';

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Auth/login.php");
    exit();
}

$sql = "
SELECT c.*, u.nom AS responsable_nom
FROM clubs c
LEFT JOIN users u ON c.responsable_id = u.id
";

$clubs = $pdo->query($sql)->fetchAll();

// Get the user's club memberships if they are a student
$user_memberships = [];
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'etudiant') {
    $stmt = $pdo->prepare("SELECT club_id, statut FROM club_members WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    while ($row = $stmt->fetch()) {
        $user_memberships[$row['club_id']] = $row['statut'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Clubs - ClubSphere</title>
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
        }

        .navbar-admin {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            padding: 15px 40px;
        }

        .container {
            padding-top: 50px;
            padding-bottom: 50px;
        }

        .card-premium {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            padding: 30px;
        }

        .table {
            background: transparent;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table thead th {
            border: none;
            color: var(--primary-accent);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 15px;
        }

        .table tbody tr {
            background: white;
            transition: transform 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        .table tbody tr:hover {
            transform: scale(1.01);
            box-shadow: 0 8px 25px rgba(108, 99, 255, 0.1);
        }

        .table tbody td {
            padding: 20px 15px;
            vertical-align: middle;
            border: none;
        }

        .table tbody tr td:first-child { border-top-left-radius: 15px; border-bottom-left-radius: 15px; }
        .table tbody tr td:last-child { border-top-right-radius: 15px; border-bottom-right-radius: 15px; }

        .btn-add {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 30px;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(108, 99, 255, 0.4);
            color: white;
        }

        .action-link {
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .edit-link { background: #E0E7FF; color: #4338CA; margin-right: 5px; }
        .edit-link:hover { background: #4338CA; color: white; }

        .delete-link { background: #FEE2E2; color: #DC2626; }
        .delete-link:hover { background: #DC2626; color: white; }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-admin">
    <div class="container-fluid">
        <a href="Acceuil_Admin.php" class="logo"><i class="fa-solid fa-shapes"></i> ClubSphere Admin</a>
        <a href="../index.php" class="btn btn-outline-secondary btn-sm rounded-pill">Retour au site</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Liste des Clubs</h2>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="ajouterCLB.php" class="btn-add"><i class="fa-solid fa-plus me-2"></i> Ajouter un Club</a>
        <?php endif; ?>
    </div>

    <div class="card-premium">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom du Club</th>
                        <th>Description</th>
                        <th>Responsable</th>
                        <th>Date de création</th>
                        <?php if (isset($_SESSION['user_role'])): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($clubs) > 0): ?>
                        <?php foreach($clubs as $club): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($club['nom']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars(substr($club['description'], 0, 50)) . (strlen($club['description']) > 50 ? '...' : '') ?></td>
                            <td>
                                <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3">
                                    <i class="fa-solid fa-user-tie me-1"></i> <?= htmlspecialchars($club['responsable_nom'] ?? 'Aucun') ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= date('d/m/Y', strtotime($club['created_at'])) ?></td>
                            <?php if (isset($_SESSION['user_role'])): ?>
                            <td>
                                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                                    <a href="modifierCLB.php?id=<?= $club['id'] ?>" class="action-link edit-link"><i class="fa-solid fa-pen"></i></a>
                                    <a href="supprimerCLb.php?id=<?= $club['id'] ?>" class="action-link delete-link" onclick="return confirm('Supprimer ce club ?')"><i class="fa-solid fa-trash"></i></a>
                                <?php elseif ($_SESSION['user_role'] === 'etudiant'): ?>
                                    <?php 
                                    $statut = $user_memberships[$club['id']] ?? null;
                                    if ($statut === 'en_attente'): ?>
                                        <button class="action-link" style="background: #FEF3C7; color: #D97706; border: none; cursor: default;" disabled><i class="fa-solid fa-clock me-1"></i> En attente</button>
                                    <?php elseif ($statut === 'accepte'): ?>
                                        <button class="action-link" style="background: #D1FAE5; color: #059669; border: none; cursor: default;" disabled><i class="fa-solid fa-check me-1"></i> Membre</button>
                                    <?php else: // null or 'refuse' ?>
                                        <a href="../Etudiant/rejoindre_club.php?id=<?= $club['id'] ?>" class="action-link" style="background: #E0E7FF; color: #4338CA;"><i class="fa-solid fa-user-plus me-1"></i> Rejoindre</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Aucun club trouvé.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>