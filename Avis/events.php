<?php session_start();
require '../Config/config.php';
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
            --primary-accent: #a855f7;
            --secondary-accent: #f472b6;
            --text-dark: #374151;
            --text-muted: #6b7280;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-pastel);
            color: var(--text-dark);
            min-height: 100vh;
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

        .event-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(168, 85, 247, 0.1);
            border-left: 5px solid var(--primary-accent);
            transition: transform 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(168, 85, 247, 0.2);
        }

        .event-title {
            font-weight: 600;
            color: var(--primary-accent);
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .event-date {
            color: var(--secondary-accent);
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .event-description {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .btn-custom {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            color: white;
            transform: scale(1.05);
        }

        .container-custom {
            max-width: 900px;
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

        <div id="eventsContainer">
            <?php
            try {
                $sql = "SELECT e.*, c.nom as club_nom FROM events e JOIN clubs c ON e.club_id = c.id ORDER BY e.date_debut ASC";
                $events = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

                if (count($events) > 0) {
                    foreach ($events as $event) {
                        echo '<div class="event-card">';
                        echo '<div class="event-title"><i class="fas fa-star"></i> ' . htmlspecialchars($event['titre']) . '</div>';
                        echo '<div class="event-date"><i class="fas fa-calendar-check"></i> ' . date('d/m/Y H:i', strtotime($event['date_debut'])) . ' - ' . htmlspecialchars($event['lieu']) . '</div>';
                        echo '<div class="badge bg-light text-primary mb-2">' . htmlspecialchars($event['club_nom']) . '</div>';
                        echo '<div class="event-description">' . htmlspecialchars($event['description'] ?? 'Pas de description') . '</div>';
                        echo '<div class="mt-3">';
                        echo '<button class="btn btn-custom btn-sm"><i class="fas fa-ticket-alt"></i> S\'inscrire</button>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="no-events"><i class="fas fa-inbox"></i> Aucun événement pour le moment. Consultez les clubs pour en créer !</div>';
                }
            } catch (Exception $e) {
                echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Erreur: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const eventCards = document.querySelectorAll('.event-card');

            eventCards.forEach(card => {
                const title = card.querySelector('.event-title').textContent.toLowerCase();
                const description = card.querySelector('.event-description').textContent.toLowerCase();

                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>

</body>

</html>
