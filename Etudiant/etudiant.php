<?php session_start();
require '../Config/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubSphere - Espace Étudiant</title>

    <!-- Police Outfit pour correspondre au thème du site -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            /* Palette Pastel pour l'Étudiant */
            --bg-pastel: #fdf4f9; /* Rose très très clair */
            --primary-accent: #a855f7; /* Violet vibrant pastel */
            --secondary-accent: #f472b6; /* Rose bonbon pastel */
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
        }

        /* Effet "Mesh Gradient" Arrière-plan animé pastel */
        body::before, body::after {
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
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(80px, 100px) scale(1.1); }
            100% { transform: translate(-40px, 40px) scale(0.9); }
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

        .navbar a.nav-link:hover::after {
            width: 100%;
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
        }

        /* HERO SECTION */
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            position: relative;
        }

        .hero-text h1 {
            font-size: 80px;
            font-weight: 900;
            line-height: 1.1;
            color: var(--text-dark);
            letter-spacing: -2px;
            margin-bottom: 20px;
        }

        .hero-text h1 span {
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text p {
            color: var(--text-muted);
            font-size: 20px;
            font-weight: 400;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .btn-main {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            border: none;
            padding: 16px 45px;
            border-radius: 50px;
            color: white;
            font-size: 18px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(244, 114, 182, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-main:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 35px rgba(244, 114, 182, 0.4);
            color: white;
        }

        .hero-img-container {
            position: relative;
        }

        .hero-img-container::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 30px;
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            top: 20px;
            left: -20px;
            z-index: -1;
            opacity: 0.5;
            transform: rotate(-3deg);
        }

        .hero-img {
            width: 500px;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            height: 500px;
            transform: rotate(2deg);
            transition: all 0.4s ease;
        }

        .hero-img-container:hover .hero-img {
            transform: rotate(0deg);
        }

        /* SECTION COMMON */
        .section {
            padding: 80px 8%;
        }

        .section-title {
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 50px;
            color: var(--text-dark);
            text-align: center;
        }
        
        .section-title span {
            color: var(--primary-accent);
        }

        /* STATISTICS CARDS */
        .stat-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            padding: 40px 20px;
            border-radius: 30px;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 10px;
            background: linear-gradient(to right, var(--secondary-accent), var(--primary-accent));
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            background: rgba(255, 255, 255, 0.9);
        }

        .stat-card h2 {
            font-size: 50px;
            font-weight: 800;
            margin-bottom: 5px;
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-card p {
            color: var(--text-dark);
            font-weight: 600;
            font-size: 18px;
            margin: 0;
        }

        /* CLUBS CARDS */
        .club-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            transition: all 0.4s ease;
            padding: 15px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .club-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(168, 85, 247, 0.15);
            border-color: rgba(168, 85, 247, 0.3);
        }

        .club-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 15px;
            transition: transform 0.5s ease;
        }

        .club-image-wrapper {
            overflow: hidden;
            border-radius: 15px;
        }

        .club-card:hover img {
            transform: scale(1.05);
        }

        .club-card h5 {
            margin-top: 20px;
            font-size: 22px;
            font-weight: 700;
            color: var(--text-dark);
            text-align: center;
        }

        .club-card button {
            width: 100%;
            margin-top: auto;
            border-radius: 50px;
            border: none;
            padding: 12px;
            background: rgba(168, 85, 247, 0.1);
            color: var(--primary-accent);
            font-weight: 700;
            transition: all 0.3s;
        }

        .club-card:hover button {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            box-shadow: 0 5px 15px rgba(244, 114, 182, 0.3);
        }

        /* EVENTS LIST */
        .event-item {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            padding: 25px 30px;
            border-radius: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        .event-item:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border-left: 5px solid var(--secondary-accent);
        }

        .event-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--secondary-accent), var(--primary-accent));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
            box-shadow: 0 5px 15px rgba(244, 114, 182, 0.3);
        }

        .event-details h4 {
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--text-dark);
        }
        
        .event-details p {
            margin: 0;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* AVIS / REVIEWS */
        .avis-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 25px;
            text-align: center;
            border: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            height: 100%;
            position: relative;
        }

        .avis-card::before {
            content: '\201C';
            font-size: 80px;
            position: absolute;
            top: -10px;
            left: 20px;
            color: var(--primary-accent);
            opacity: 0.2;
            font-family: serif;
        }

        .avis-card p {
            font-size: 18px;
            font-weight: 500;
            color: var(--text-dark);
            font-style: italic;
            margin-bottom: 20px;
        }

        .avis-card h6 {
            color: var(--primary-accent);
            font-weight: 800;
            font-size: 18px;
            margin: 0;
        }

        /* FOOTER */
        .footer {
            padding: 40px;
            text-align: center;
            color: var(--text-muted);
            font-weight: 500;
            border-top: 1px solid rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.3);
            backdrop-filter: blur(10px);
        }

        /* Badge decoration */
        .badge-student {
            background: rgba(244, 114, 182, 0.15);
            color: var(--secondary-accent);
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 15px;
        }

        /* Nouveaux designs flottants */
        .floating-shape {
            position: absolute;
            z-index: -1;
            filter: blur(5px);
            opacity: 0.6;
            animation: rotateShape 25s infinite linear;
        }
        
        .shape-1 {
            width: 150px;
            height: 150px;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            background: linear-gradient(135deg, var(--primary-accent), #c084fc);
            top: 20%;
            left: 5%;
        }

        .shape-2 {
            width: 100px;
            height: 100px;
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            background: linear-gradient(135deg, var(--secondary-accent), #f9a8d4);
            bottom: 20%;
            right: 5%;
            animation-direction: reverse;
        }

        @keyframes rotateShape {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .btn-outline-main {
            border: 2px solid var(--primary-accent);
            color: var(--primary-accent);
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            background: transparent;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline-main:hover {
            background: var(--primary-accent);
            color: white;
            box-shadow: 0 10px 25px rgba(168, 85, 247, 0.3);
            transform: translateY(-3px);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg d-flex justify-content-between">
        <a href="index.php" class="logo"><i class="fa-solid fa-shapes"></i> ClubSphere</a>

        <div class="d-none d-md-flex align-items-center">
            <a href="../clubs/listeclubs.php" class="nav-link">Clubs</a>
            <a href="../Avis/events.php" class="nav-link">Événements</a>
            <a href="../Avis/avis.php" class="nav-link">Avis</a>
            <a href="mes_clubs.php" class="nav-link btn-profile ms-3" style="background: linear-gradient(135deg, #38bdf8, #818cf8);"><i class="fa-solid fa-users-gear"></i> Mes Clubs</a>
            <a href="../profil/profil.php" class="nav-link btn-profile ms-3"><i class="fa-regular fa-user"></i> Mon Profil</a>
        </div>
    </nav>

    <!-- HERO -->
    <div class="hero d-flex flex-row-reverse align-items-center">
        
        <!-- Elements graphiques animés -->
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>

        <div class="hero-text" style="flex: 1; padding-left: 50px;">
            <div class="badge-student"><i class="fa-solid fa-star me-2"></i>Espace Étudiant</div>
            <h1>Construis Ton <br> Avenir <span>Étudiant</span></h1>
            <p>Rejoins des clubs passionnants, participe à des événements exclusifs et connecte-toi avec la communauté.</p>

            <a href="../Admin/listeclubs.php" class="btn-main">
                Commencer l'Aventure <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="hero-img-container d-none d-lg-block" style="flex: 1;">
            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=2070&auto=format&fit=crop" class="hero-img" alt="Étudiants sur le campus">
        </div>
    </div>

    <!-- STATS -->
    <div class="section">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="stat-card">
                    <h2>120+</h2>
                    <p>Clubs Actifs</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <h2>300+</h2>
                    <p>Événements par an</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <h2>10K+</h2>
                    <p>Étudiants Inscrits</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CLUBS -->
    <div class="section">
        <h2 class="section-title">🔥 Clubs <span>Tendance</span></h2>

        <div class="row mt-5 g-4">
            <?php
            $clubs = [
                ["AI & Tech Club", "https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2069&auto=format&fit=crop"],
                ["Design Sprint", "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1974&auto=format&fit=crop"],
                ["Startup & Pitch", "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop"]
            ];

            foreach ($clubs as $c) {
                echo '
                <div class="col-md-4">
                    <div class="club-card">
                        <div class="club-image-wrapper">
                            <img src="' . $c[1] . '" alt="Image du club">
                        </div>
                        <h5>' . $c[0] . '</h5>
                        <button><i class="fa-solid fa-user-plus me-2"></i>Rejoindre</button>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>

    <!-- EVENTS -->
    <div class="section">
        <h2 class="section-title">📅 Prochains <span>Événements</span></h2>

        <div class="row justify-content-center mt-5">
            <div class="col-lg-8">
                <div class="event-item">
                    <div class="event-icon"><i class="fa-solid fa-rocket"></i></div>
                    <div class="event-details">
                        <h4>Hackathon 2026 - Innovation UI</h4>
                        <p>Le 15 Avril 2026 • Campus Principal</p>
                    </div>
                </div>
                
                <div class="event-item">
                    <div class="event-icon" style="background: linear-gradient(135deg, #34d399, #10b981);"><i class="fa-solid fa-microphone-lines"></i></div>
                    <div class="event-details">
                        <h4>Startup Pitch : Lève tes premiers fonds</h4>
                        <p>Le 20 Mai 2026 • Amphithéâtre A</p>
                    </div>
                </div>
                
                <div class="event-item">
                    <div class="event-icon" style="background: linear-gradient(135deg, #fbbf24, #f59e0b);"><i class="fa-solid fa-palette"></i></div>
                    <div class="event-details">
                        <h4>Design Workshop : Maîtriser Figma</h4>
                        <p>Le 5 Juin 2026 • Salle Créative</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AVIS -->
    <div class="section">
        <h2 class="section-title">💬 L'Avis des <span>Étudiants</span></h2>

        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="avis-card">
                    <p>"Une expérience incroyable ! J'ai pu rencontrer tant de personnes partageant ma passion pour l'IA."</p>
                    <h6>Amine D.</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="avis-card">
                    <p>"La meilleure plateforme de l'université. Les événements organisés sont toujours top qualité."</p>
                    <h6>Nour M.</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="avis-card">
                    <p>"Rejoindre le club de design a totalement boosté mon portfolio. Je valide à 100%!"</p>
                    <h6>Youssef K.</h6>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="../Avis/avis.php" class="btn-outline-main">Voir plus d'avis <i class="fa-solid fa-arrow-right ms-2"></i></a>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2026 ClubSphere. Conçu pour les étudiants, par des étudiants.
    </div>

    <!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>