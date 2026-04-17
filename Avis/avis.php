<?php session_start();
require '../Config/config.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avis Étudiants - ClubSphere</title>

    <!-- Police Outfit pour correspondre au thème du site -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            /* Mêmes couleurs pastel que la page étudiant */
            --bg-pastel: #fdf4f9;
            --primary-accent: #a855f7;
            --secondary-accent: #f472b6;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.8);
            --text-dark: #374151;
            --text-muted: #6b7280;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-pastel);
            color: var(--text-dark);
            min-height: 100vh;
            position: relative;
            z-index: 1;
            overflow-x: hidden;
            padding-bottom: 50px;
        }

        /* Effet "Mesh Gradient" dynamique (identique à étudiant) */
        body::before,
        body::after {
            content: '';
            position: fixed;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            filter: blur(100px);
            z-index: -1;
            animation: floatOrb 20s infinite alternate ease-in-out;
            opacity: 0.6;
        }

        body::before {
            background: linear-gradient(135deg, rgba(244, 114, 182, 0.4), rgba(253, 164, 175, 0.4));
            top: -150px;
            left: -150px;
        }

        body::after {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.4), rgba(192, 132, 252, 0.4));
            bottom: -150px;
            right: -150px;
            animation-duration: 25s;
            animation-direction: alternate-reverse;
        }

        @keyframes floatOrb {
            0% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(80px, 100px) scale(1.1);
            }

            100% {
                transform: translate(-40px, 40px) scale(0.9);
            }
        }

        /* NAVBAR PREMIUM GLASSMORPHISM */
        .navbar {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 15px 40px;
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar a.nav-link {
            color: var(--text-dark) !important;
            font-weight: 600;
            margin: 0 10px;
            position: relative;
            transition: all 0.3s;
        }

        .navbar a.nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: -5px;
            left: 0;
            background: linear-gradient(to right, var(--secondary-accent), var(--primary-accent));
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .navbar a.nav-link:hover::after,
        .navbar a.nav-link.active::after {
            width: 100%;
        }

        .navbar a.nav-link.active {
            color: var(--primary-accent) !important;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .btn-profile {
            background: linear-gradient(135deg, var(--primary-accent), #9333ea);
            color: white !important;
            border: none;
            border-radius: 30px;
            padding: 8px 25px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3);
            transition: all 0.3s ease;
        }

        .btn-profile:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(168, 85, 247, 0.4);
            color: white !important;
        }

        /* PAGE HEADER */
        .page-header {
            text-align: center;
            padding: 60px 20px 40px;
        }

        .page-header h2 {
            font-size: 45px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .page-header h2 span {
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-header p {
            font-size: 18px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
        }

        /* AVIS CARDS - Effet Premium Glassmorphism */
        .avis-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 25px;
            text-align: center;
            border: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            height: 100%;
            position: relative;
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .avis-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(168, 85, 247, 0.15);
            border-color: rgba(168, 85, 247, 0.3);
        }

        .avis-card::before {
            content: '\201C';
            font-size: 100px;
            line-height: 1;
            position: absolute;
            top: -10px;
            left: 20px;
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0.2;
            font-family: serif;
        }

        .stars {
            color: #fbbf24;
            font-size: 18px;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .quote-text {
            font-size: 16px;
            font-weight: 500;
            color: var(--text-dark);
            font-style: italic;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }

        .author-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px dashed rgba(244, 114, 182, 0.3);
        }

        .avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
            transition: transform 0.3s;
        }

        .avis-card:hover .avatar {
            transform: scale(1.1);
        }

        .author-name {
            color: var(--primary-accent);
            font-weight: 800;
            font-size: 18px;
            margin: 0;
        }

        .club-name {
            color: var(--secondary-accent);
            font-weight: 600;
            font-size: 13px;
            background: rgba(244, 114, 182, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR IDENTIQUE A PAGE ETUDIANT -->
    <nav class="navbar navbar-expand-lg d-flex justify-content-between">
        <a href="../index.php" class="logo"><i class="fa-solid fa-shapes"></i> ClubSphere</a>

        <div class="d-none d-md-flex align-items-center">
            <a href="../index.php" class="nav-link">Accueil</a>
            <a href="../Admin/listeclubs.php" class="nav-link">Clubs</a>
            <a href="events.php" class="nav-link">Événements</a>
            <a href="avis.php" class="nav-link active">Avis</a>
            <a href="../Etudiant/etudiant.php" class="nav-link btn-profile ms-3"><i class="fa-regular fa-user"></i> Mon Profil</a>
        </div>
    </nav>

    <!-- TITLE -->
    <div class="container page-header">
        <h2>💬 La parole aux <span>Étudiants</span></h2>
        <p>Découvrez les expériences réelles et les retours de nos membres sur les différents clubs et événements de la
            communauté.</p>
    </div>

    <!-- AVIS LIST -->
    <div class="container pb-5">
        <div class="row g-4">

            <?php
            $avis = [
                ["⭐⭐⭐⭐⭐", "Expérience incroyable, j’ai beaucoup appris.", "Amine", "Startup Club", 1],
                ["⭐⭐⭐⭐", "Très bonne ambiance et organisation.", "Nour", "Design Club", 5],
                ["⭐⭐⭐⭐⭐", "J’ai trouvé ma passion grâce aux clubs.", "Youssef", "AI & Tech Club", 12],
                ["⭐⭐⭐⭐⭐", "Des événements très utiles pour la construction de mon CV.", "Sara", "Business Club", 3],
                ["⭐⭐⭐⭐", "Bonne expérience globale lors du dernier Hackathon.", "Ali", "Gaming Club", 8],
                ["⭐⭐⭐⭐⭐", "J’ai rencontré des personnes formidables.", "Leila", "Music Club", 15],
                ["⭐⭐⭐⭐", "Interface simple et efficace pour s'inscrire.", "Omar", "Tech Club", 9],
                ["⭐⭐⭐⭐⭐", "Top plateforme pour la vie étudiante.", "Maha", "Science Club", 6],
                ["⭐⭐⭐⭐⭐", "J’ai développé mes compétences rapidement. Merci !", "Karim", "Robotics Club", 11],
                ["⭐⭐⭐⭐", "Très bon encadrement durant les sessions.", "Rania", "Art Club", 14],
                ["⭐⭐⭐⭐⭐", "Les workshops sont vraiment de qualité excellente.", "Hatem", "Startup Club", 7],
                ["⭐⭐⭐⭐", "Bonne organisation globale des clubs.", "Dhia", "Sport Club", 10]
            ];

            foreach ($avis as $a) {
                echo '
                <div class="col-md-4 col-sm-6">
                    <div class="avis-card">
                        <div class="stars">' . $a[0] . '</div>
                        <p class="quote-text">"' . $a[1] . '"</p>
                        
                        <div class="author-box">
                            <img src="https://i.pravatar.cc/100?img=' . $a[4] . '" class="avatar" alt="Avatar">
                            <h6 class="author-name">' . $a[2] . '</h6>
                            <span class="club-name"><i class="fa-solid fa-tag me-1"></i> ' . $a[3] . '</span>
                        </div>
                    </div>
                </div>';
            }
            ?>

        </div>
    </div>

    <!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>