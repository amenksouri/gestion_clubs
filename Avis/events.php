<?php session_start();
require '../Config/config.php';

$my_clubs = [];
$my_events = [];
if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'etudiant') {
    $stmt = $pdo->prepare("SELECT club_id FROM club_members WHERE user_id = ? AND statut = 'accepte'");
    $stmt->execute([$_SESSION['user_id']]);
    $my_clubs = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $stmt2 = $pdo->prepare("SELECT event_id FROM event_participants WHERE user_id = ?");
    $stmt2->execute([$_SESSION['user_id']]);
    $my_events = $stmt2->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Événements - ClubSphere</title>

    <!-- Police Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-pastel: #fdf4f9;
            --primary-accent: #6C63FF;
            --secondary-accent: #FF6584;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.6);
            --text-dark: #2A2D34;
            --text-muted: #6b7280;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fafafe;
            color: var(--text-dark);
            min-height: 100vh;
            background-image: radial-gradient(circle at top right, rgba(108, 99, 255, 0.1), transparent),
                              radial-gradient(circle at bottom left, rgba(255, 101, 132, 0.1), transparent);
        }

        .header {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
        }

        .header h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin: 0;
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

        .btn-custom {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-custom:hover {
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            color: white;
            transform: scale(1.05);
        }

        .container-custom {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .no-events {
            text-align: center;
            color: var(--text-muted);
            padding: 40px;
            font-size: 1.1rem;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1><i class="fas fa-calendar-alt"></i> Événements ClubSphere</h1>
        <p>Découvrez tous les événements des clubs</p>
    </div>

    <div class="container-custom">
        <div class="row mb-4">
            <div class="col-md-6">
                <input type="text" class="form-control" id="searchInput" placeholder="Rechercher un événement...">
            </div>
            <div class="col-md-6 text-end">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="avis.php" class="btn btn-custom"><i class="fas fa-arrow-left"></i> Retour</a>
                <?php endif; ?>
            </div>
        </div>

        <div id="eventsContainer" class="card-premium">
            <div class="table-responsive">
                <table class="table" id="eventsTable">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Date et Heure</th>
                            <th>Lieu</th>
                            <th>Clubs Associés</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            <?php
            try {
                $sql = "
                SELECT e.id, e.titre, e.description, e.date_debut, e.date_fin, e.lieu, e.created_at, e.updated_at, GROUP_CONCAT(c.nom SEPARATOR ', ') AS club_nom, GROUP_CONCAT(c.id) AS club_ids
                FROM events e
                LEFT JOIN event_clubs ec ON e.id = ec.event_id
                LEFT JOIN clubs c ON ec.club_id = c.id
                GROUP BY e.id, e.titre, e.description, e.date_debut, e.date_fin, e.lieu, e.created_at, e.updated_at
                ORDER BY e.date_debut ASC
                ";
                $events = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

                if (count($events) > 0) {
                    foreach ($events as $event) {
                        $event_club_ids = $event['club_ids'] ? explode(',', $event['club_ids']) : [];
                        $is_member = false;
                        foreach ($event_club_ids as $cid) {
                            if (in_array($cid, $my_clubs)) {
                                $is_member = true;
                                break;
                            }
                        }
                        $is_enrolled = in_array($event['id'], $my_events ?? []);

                        echo '<tr class="event-row">';
                        echo '<td class="fw-bold text-dark searchable-title">' . htmlspecialchars($event['titre']) . '<br><small class="text-muted fw-normal searchable-desc">' . htmlspecialchars($event['description'] ?? '') . '</small></td>';
                        echo '<td><span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3"><i class="fa-solid fa-calendar me-1"></i> ' . date('d/m/Y H:i', strtotime($event['date_debut'])) . '</span></td>';
                        echo '<td class="text-muted">' . htmlspecialchars($event['lieu']) . '</td>';
                        echo '<td><span class="badge bg-info text-dark rounded-pill px-3">' . htmlspecialchars($event['club_nom'] ?? 'Aucun club') . '</span></td>';
                        echo '<td>';
                        
                        if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'etudiant') {
                            if ($is_enrolled) {
                                echo '<button class="btn btn-secondary btn-sm rounded-pill" disabled><i class="fas fa-check"></i> Déjà inscrit</button>';
                            } elseif ($is_member) {
                                echo '<a href="../Etudiant/participer_event.php?id=' . $event['id'] . '" class="btn-custom"><i class="fas fa-ticket-alt"></i> S\'inscrire</a>';
                            } else {
                                echo '<button class="btn btn-secondary btn-sm rounded-pill" disabled title="Vous devez être membre du club organisé"><i class="fas fa-lock"></i> Adhésion requise</button>';
                            }
                        } elseif (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'admin') {
                            echo '<a href="../Admin/modifier_event.php?id=' . $event['id'] . '" class="btn-custom"><i class="fas fa-pen"></i> Modifier</a>';
                        } else {
                            echo '<a href="../Auth/login.php" class="btn-custom"><i class="fas fa-sign-in-alt"></i> Connectez-vous</a>';
                        }
                        
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-inbox d-block mb-2 text-primary" style="font-size:2rem;"></i> Aucun événement pour le moment.</td></tr>';
                }
            } catch (Exception $e) {
                echo '<tr><td colspan="5" class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Erreur: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
            }
            ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const eventRows = document.querySelectorAll('.event-row');

            eventRows.forEach(row => {
                const title = row.querySelector('.searchable-title').textContent.toLowerCase();
                const description = row.querySelector('.searchable-desc').textContent.toLowerCase();

                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>

</body>

</html>
