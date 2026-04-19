<?php session_start(); 
require 'Config/config.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubSphere - La vie étudiante, en mieux.</title>
    <!-- Police Outline moderne -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg-color: #fdf2f8;
            /* Rose très clair */
            --text-color: #4c1d95;
            /* Violet foncé */
            --text-muted: #7e22ce;
            /* Violet moyen */
            --primary-color: #f472b6;
            /* Rose bonbon */
            --primary-hover: #db2777;
            /* Rose plus foncé */
            --accent-color: #a855f7;
            /* Violet vibrant */
            --card-bg: white;
            --border-color: rgba(244, 114, 182, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            overflow-x: hidden;
            background-image:
                radial-gradient(circle at top right, rgba(244, 114, 182, 0.2), transparent 50%),
                radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.15), transparent 50%);
            background-attachment: fixed;
        }

        /* 1. Header / Navigation */
        header {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 4px 20px rgba(244, 114, 182, 0.05);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(to right, #ec4899, #8b5cf6);
            -webkit-background-clip: text;
            color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: #6b21a8;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.05rem;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary-hover);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: -4px;
            left: 0;
            background: linear-gradient(to right, #f472b6, #c084fc);
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            font-weight: 600;
            border-radius: 99px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f472b6, #ec4899);
            color: white;
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(236, 72, 153, 0.4);
            background: linear-gradient(135deg, #ec4899, #db2777);
        }

        .btn-login {
            background: white;
            color: #d946ef;
            border: 2px solid #fbcfe8;
        }

        .btn-login:hover {
            background: #fdf2f8;
            border-color: #f9a8d4;
            color: #c026d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(244, 114, 182, 0.15);
        }

        .btn-icon {
            background: linear-gradient(135deg, #c084fc, #a855f7);
            color: white;
            box-shadow: 0 8px 20px rgba(168, 85, 247, 0.3);
        }

        .btn-icon:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(168, 85, 247, 0.4);
            background: linear-gradient(135deg, #a855f7, #9333ea);
        }

        /* Container & Titles */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section {
            padding: 6rem 0;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 4rem;
            color: #4c1d95;
            letter-spacing: -1px;
        }

        .section-title span {
            background: linear-gradient(to right, #ec4899, #8b5cf6);
            -webkit-background-clip: text;
            color: transparent;
        }

        /* 2. Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 4.5rem;
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: #4c1d95;
            letter-spacing: -2px;
        }

        .hero-content h1 span {
            background: linear-gradient(to right, #f472b6, #c084fc);
            -webkit-background-clip: text;
            color: transparent;
        }

        .hero-content p {
            font-size: 1.25rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }

        /* Recherche supprimée : Styles retirés */

        .hero-actions {
            display: flex;
            gap: 1rem;
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            width: 100%;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(168, 85, 247, 0.2);
            transform: rotate(2deg);
            transition: transform 0.4s ease;
            object-fit: cover;
            height: 400px;
        }

        .hero-image:hover img {
            transform: rotate(0deg);
        }

        .hero-deco {
            position: absolute;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            width: 100%;
            height: 100%;
            border-radius: 30px;
            top: -20px;
            left: 20px;
            z-index: -1;
            opacity: 0.3;
        }

        .hero-deco-2 {
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f472b6, #fda4af);
            filter: blur(20px);
            top: -30px;
            left: -30px;
            opacity: 0.6;
            z-index: -2;
        }

        /* 3. Sections clés */
        /* Clubs */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2.5rem;
        }

        .card {
            background: var(--card-bg);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(244, 114, 182, 0.08);
            transition: all 0.4s ease;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px rgba(244, 114, 182, 0.15);
            border-color: #f9a8d4;
        }

        .card-img {
            height: 220px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .card:hover .card-img {
            transform: scale(1.05);
        }

        .card-img-wrapper {
            overflow: hidden;
        }

        .card-content {
            padding: 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            color: #4c1d95;
        }

        .card-meta {
            color: #ec4899;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-meta svg {
            width: 18px;
            height: 18px;
        }

        .card-link {
            margin-top: auto;
            color: #a855f7;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s;
        }

        .card-link:hover {
            color: #9333ea;
        }

        .card-link svg {
            transition: transform 0.3s;
        }

        .card-link:hover svg {
            transform: translateX(5px);
        }

        /* Événements */
        .events-bg {
            background: linear-gradient(to bottom, transparent, rgba(253, 242, 248, 0.8), transparent);
        }

        .event-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            display: flex;
            gap: 2.5rem;
            align-items: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 30px rgba(168, 85, 247, 0.05);
            border: 1px solid #fce7f3;
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 40px rgba(168, 85, 247, 0.12);
            border-color: #e9d5ff;
        }

        .event-date {
            background: linear-gradient(135deg, #f472b6, #a855f7);
            color: white;
            padding: 1.5rem 1rem;
            border-radius: 20px;
            text-align: center;
            min-width: 110px;
            box-shadow: 0 10px 25px rgba(168, 85, 247, 0.3);
        }

        .event-date span.day {
            display: block;
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.2rem;
        }

        .event-date span.month {
            text-transform: uppercase;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .event-details {
            flex: 1;
        }

        .event-details h3 {
            font-size: 1.6rem;
            margin-bottom: 0.8rem;
            color: #4c1d95;
            font-weight: 700;
        }

        .event-location {
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }

        /* Comment ça marche */
        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 3rem;
            text-align: center;
            position: relative;
        }

        .step-icon {
            width: 90px;
            height: 90px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            box-shadow: 0 15px 30px rgba(244, 114, 182, 0.15);
            color: #ec4899;
            position: relative;
            z-index: 2;
            border: 2px solid #fbcfe8;
        }

        /* Connecteurs entre les étapes */
        .steps::before {
            content: '';
            position: absolute;
            top: 45px;
            left: 15%;
            right: 15%;
            height: 3px;
            background: linear-gradient(to right, transparent, rgba(244, 114, 182, 0.5), transparent);
            z-index: 1;
        }

        .step h3 {
            margin-bottom: 1rem;
            font-size: 1.4rem;
            color: #4c1d95;
            font-weight: 700;
        }

        .step p {
            color: var(--text-muted);
            font-size: 1.1rem;
            padding: 0 1rem;
        }

        /* 5. Footer */
        footer {
            background: white;
            padding: 2.5rem 2rem 1.5rem;
            border-top: 1px solid #fce7f3;
            margin-top: 2.5rem;
        }

        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-brand .logo {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .footer-brand p {
            color: var(--text-muted);
            margin-bottom: 2rem;
            font-size: 1.05rem;
            max-width: 300px;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #fdf2f8;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ec4899;
            transition: all 0.3s;
            text-decoration: none;
            border: 1px solid #fce7f3;
        }

        .social-links a:hover {
            background: linear-gradient(135deg, #f472b6, #ec4899);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
            border-color: transparent;
        }

        .footer-links h4 {
            font-size: 1.2rem;
            margin-bottom: 1.8rem;
            color: #4c1d95;
            font-weight: 700;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 1rem;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s;
            font-size: 1.05rem;
        }

        .footer-links a:hover {
            color: #ec4899;
            padding-left: 5px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid #fce7f3;
            color: #a855f7;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Icons SVG pour le footer et meta */
        svg {
            width: 24px;
            height: 24px;
        }

        @media (max-width: 992px) {
            .hero-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-actions {
                justify-content: center;
            }

            .hero-content h1 {
                font-size: 3.5rem;
            }

            .steps::before {
                display: none;
            }

            .grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {

            .grid-3,
            .steps {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .social-links {
                justify-content: center;
            }

            .event-card {
                flex-direction: column;
                gap: 1.5rem;
                text-align: center;
            }
        }

        /* Animations & Premium UI additions */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.5, 0, 0, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stats section CSS */
        .stats-section {
            background: linear-gradient(135deg, rgba(244, 114, 182, 0.1), rgba(168, 85, 247, 0.1));
            border-radius: 40px;
            margin: 4rem auto;
            max-width: 1100px;
            padding: 3rem 2rem;
            border: 1px solid rgba(244,114,182,0.2);
            box-shadow: 0 15px 35px rgba(168,85,247,0.05);
        }

        .stats-grid {
            display: flex;
            justify-content: space-around;
            text-align: center;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .stat-item {
            flex: 1;
            min-width: 200px;
            padding: 1rem;
        }

        .stat-item.bordered {
            border-left: 2px dashed rgba(244,114,182,0.3);
            border-right: 2px dashed rgba(244,114,182,0.3);
        }
        
        @media (max-width: 768px) {
            .stat-item.bordered { border: none; }
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .stat-label {
            font-size: 1.2rem;
            color: #4c1d95;
            font-weight: 500;
        }

        /* Header animation */
        header {
            transition: all 0.4s ease;
        }
        header.scrolled {
            padding: 0.5rem 0;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 30px rgba(244, 114, 182, 0.15);
        }
    </style>
</head>

<body>

    <!-- 1. Header / Navigation -->
    <header id="main-header">
        <div class="nav-container">
            <a href="index.php" class="logo">ClubSphere</a>
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="clubs/listeclubs.php">Clubs</a></li>
                <li><a href="Avis/events.php">Événements</a></li>
            </ul>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'etudiant'): ?>
                        <a href="Etudiant/mes_clubs.php" class="btn btn-login" style="border-color: #38bdf8; color: #0284c7;">Mes Clubs</a>
                    <?php endif; ?>
                    <a href="profil/profil.php" class="btn btn-login">Mon Profil</a>
                    <a href="Auth/logout.php" class="btn btn-primary">Déconnexion</a>
                <?php else: ?>
                    <a href="Auth/inscrire.php" class="btn btn-primary">S'inscrire</a>
                    <a href="Auth/login.php" class="btn btn-login">Se connecter</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- 2. Hero Section -->
    <section id="accueil" class="hero reveal">
        <div class="container hero-grid">
            <div class="hero-content">
                <h1>Vis tes meilleures <span>années étudiantes</span> ✨</h1>
                <p>Rejoins des clubs passionnants, crée des liens inoubliables, et participe aux événements les plus
                    cools du campus.</p>

                <!-- Section recherche enlevée -->

                <div class="hero-actions">
                    <a href="Admin/listeclubs.php" class="btn btn-primary">Découvrir les clubs</a>
                    <a href="Auth/inscrire.php" class="btn btn-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                        S'inscrire
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-deco-2"></div>
                <div class="hero-deco"></div>
                <!-- Image Unsplash HD reflétant la vie étudiante avec des couleurs vives -->
                <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=2070&auto=format&fit=crop"
                    alt="Groupe d'étudiants heureux">
            </div>
        </div>
    </section>
    <!-- Section: Statistiques -->
    <section class="section stats-section reveal">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3 class="stat-number" style="color: #ec4899;">+<span class="count" data-target="120">0</span></h3>
                    <p class="stat-label">Clubs Actifs</p>
                </div>
                <div class="stat-item bordered">
                    <h3 class="stat-number" style="color: #a855f7;"><span class="count" data-target="5000">0</span>+</h3>
                    <p class="stat-label">Étudiants Inscrits</p>
                </div>
                <div class="stat-item">
                    <h3 class="stat-number" style="color: #f472b6;"><span class="count" data-target="300">0</span>+</h3>
                    <p class="stat-label">Événements par an</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NOUVELLE IDEE : Événement Phare avec Compte à rebours -->
    <section class="section reveal" style="padding-top: 2rem; padding-bottom: 4rem;">
        <div class="container">
            <h2 class="section-title">L'Événement <span>Phare</span> 🚀</h2>
            
            <div style="
                background: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
                border-radius: 40px;
                padding: 5rem 2rem;
                position: relative;
                overflow: hidden;
                box-shadow: 0 30px 60px rgba(76, 29, 149, 0.3);
                color: white;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                z-index: 1;
            ">
                <!-- Overlay sombre pour la lisibilité -->
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(76, 29, 149, 0.85), rgba(236, 72, 153, 0.75)); z-index: -1;"></div>
                
                <div style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); padding: 0.5rem 1.5rem; border-radius: 99px; font-weight: 700; margin-bottom: 2rem; border: 1px solid rgba(255,255,255,0.3); letter-spacing: 2px; text-transform: uppercase; animation: pulse 2s infinite;">🔜 Bientôt sur le Campus</div>
                
                <style>
                    @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(255,255,255,0.4); } 70% { box-shadow: 0 0 0 10px rgba(255,255,255,0); } 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0); } }
                </style>

                <h3 style="font-size: 4rem; font-weight: 800; margin-bottom: 1rem; text-shadow: 0 5px 15px rgba(0,0,0,0.3); line-height: 1.1;">Festival des Clubs <span style="color: #fbcfe8;">2026</span></h3>
                <p style="font-size: 1.3rem; max-width: 650px; margin-bottom: 3.5rem; text-shadow: 0 2px 5px rgba(0,0,0,0.3); opacity: 0.95; line-height: 1.6;">Le plus grand rassemblement de l'année ! Viens découvrir tous les clubs, participe à des ateliers géants et profite du grand concert de clôture. Une soirée inoubliable garantie.</p>
                
                <!-- Compte à rebours interactif -->
                <div id="countdown" style="display: flex; gap: 2rem; margin-bottom: 3.5rem;">
                    <div class="cd-box" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.3); padding: 1.5rem 2rem; border-radius: 24px; min-width: 130px; box-shadow: 0 15px 35px rgba(0,0,0,0.2), inset 0 0 20px rgba(255,255,255,0.05); transform: translateY(0); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)';" onmouseout="this.style.transform='translateY(0)';">
                        <div id="cd-days" style="font-size: 4rem; font-weight: 800; line-height: 1;">00</div>
                        <div style="font-size: 1.1rem; text-transform: uppercase; letter-spacing: 2px; opacity: 0.9; margin-top: 0.5rem; font-weight: 600;">Jours</div>
                    </div>
                    <div class="cd-box" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.3); padding: 1.5rem 2rem; border-radius: 24px; min-width: 130px; box-shadow: 0 15px 35px rgba(0,0,0,0.2), inset 0 0 20px rgba(255,255,255,0.05); transform: translateY(0); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)';" onmouseout="this.style.transform='translateY(0)';">
                        <div id="cd-hours" style="font-size: 4rem; font-weight: 800; line-height: 1;">00</div>
                        <div style="font-size: 1.1rem; text-transform: uppercase; letter-spacing: 2px; opacity: 0.9; margin-top: 0.5rem; font-weight: 600;">Heures</div>
                    </div>
                    <div class="cd-box" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.3); padding: 1.5rem 2rem; border-radius: 24px; min-width: 130px; box-shadow: 0 15px 35px rgba(0,0,0,0.2), inset 0 0 20px rgba(255,255,255,0.05); transform: translateY(0); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)';" onmouseout="this.style.transform='translateY(0)';">
                        <div id="cd-minutes" style="font-size: 4rem; font-weight: 800; line-height: 1;">00</div>
                        <div style="font-size: 1.1rem; text-transform: uppercase; letter-spacing: 2px; opacity: 0.9; margin-top: 0.5rem; font-weight: 600;">Minutes</div>
                    </div>
                    <div class="cd-box" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.3); padding: 1.5rem 2rem; border-radius: 24px; min-width: 130px; box-shadow: 0 15px 35px rgba(0,0,0,0.2), inset 0 0 20px rgba(255,255,255,0.05); transform: translateY(0); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)';" onmouseout="this.style.transform='translateY(0)';">
                        <div id="cd-seconds" style="font-size: 4rem; font-weight: 800; line-height: 1; color: #fbcfe8; text-shadow: 0 0 15px rgba(251,207,232,0.5);">00</div>
                        <div style="font-size: 1.1rem; text-transform: uppercase; letter-spacing: 2px; opacity: 0.9; margin-top: 0.5rem; font-weight: 600;">Secondes</div>
                    </div>
                </div>
                
                <a href="Avis/events.php" style="background: white; color: #db2777; padding: 1.2rem 3.5rem; font-size: 1.3rem; font-weight: 800; border-radius: 99px; text-decoration: none; box-shadow: 0 20px 40px rgba(0,0,0,0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 25px 50px rgba(0,0,0,0.4)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.3)';">Réserver ma place 🎟️</a>
            </div>
        </div>
        
        <script>
            // Script pour le compte à rebours dynamique
            const countDownDate = new Date().getTime() + (18 * 24 * 60 * 60 * 1000) + (8 * 60 * 60 * 1000) + (23 * 60 * 1000); // Ex: dans 18 jours
            
            const x = setInterval(function() {
                const now = new Date().getTime();
                const distance = countDownDate - now;
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                document.getElementById("cd-days").innerText = days < 10 ? '0' + days : days;
                document.getElementById("cd-hours").innerText = hours < 10 ? '0' + hours : hours;
                document.getElementById("cd-minutes").innerText = minutes < 10 ? '0' + minutes : minutes;
                document.getElementById("cd-seconds").innerText = seconds < 10 ? '0' + seconds : seconds;
                
                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("countdown").innerHTML = "<h2 style='font-size: 3.5rem; letter-spacing:-1px;'>L'événement a commencé ! 🎉</h2>";
                }
            }, 1000);
            
            // Gestion responsive pour le compte à rebours
            const style = document.createElement('style');
            style.innerHTML = `
                @media (max-width: 900px) { 
                    #countdown { flex-wrap: wrap; justify-content: center; gap: 1rem !important; } 
                    .cd-box { min-width: 110px !important; padding: 1.2rem !important; } 
                    .cd-box div:first-child { font-size: 2.8rem !important; } 
                }
                @media (max-width: 600px) {
                    .cd-box { min-width: 45% !important; }
                    .section-title { font-size: 2.5rem !important; }
                }
            `;
            document.head.appendChild(style);
        </script>
    </section>

    <!-- Section: Catégories -->
    <section class="section reveal">
        <div class="container">
            <h2 class="section-title">Explore tes <span>passions</span> 🎨</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                
                <a href="Admin/listeclubs.php?cat=sport" style="text-decoration: none; background: white; padding: 2rem; border-radius: 24px; text-align: center; box-shadow: 0 10px 30px rgba(168,85,247,0.05); border: 1px solid #fce7f3; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.borderColor='#f9a8d4';this.style.boxShadow='0 20px 40px rgba(244,114,182,0.15)';" onmouseout="this.style.transform='translateY(0)';this.style.borderColor='#fce7f3';this.style.boxShadow='0 10px 30px rgba(168,85,247,0.05)';">
                    <div style="font-size: 3.5rem; margin-bottom: 1rem; filter: drop-shadow(0 10px 10px rgba(0,0,0,0.1));">⚽</div>
                    <h3 style="color: #4c1d95; font-size: 1.4rem;">Sports & eSport</h3>
                </a>

                <a href="Admin/listeclubs.php?cat=arts" style="text-decoration: none; background: white; padding: 2rem; border-radius: 24px; text-align: center; box-shadow: 0 10px 30px rgba(168,85,247,0.05); border: 1px solid #e9d5ff; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.borderColor='#d8b4fe';this.style.boxShadow='0 20px 40px rgba(168,85,247,0.15)';" onmouseout="this.style.transform='translateY(0)';this.style.borderColor='#e9d5ff';this.style.boxShadow='0 10px 30px rgba(168,85,247,0.05)';">
                    <div style="font-size: 3.5rem; margin-bottom: 1rem; filter: drop-shadow(0 10px 10px rgba(0,0,0,0.1));">🎭</div>
                    <h3 style="color: #4c1d95; font-size: 1.4rem;">Arts & Culture</h3>
                </a>

                <a href="Admin/listeclubs.php?cat=tech" style="text-decoration: none; background: white; padding: 2rem; border-radius: 24px; text-align: center; box-shadow: 0 10px 30px rgba(168,85,247,0.05); border: 1px solid #fce7f3; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.borderColor='#f9a8d4';this.style.boxShadow='0 20px 40px rgba(244,114,182,0.15)';" onmouseout="this.style.transform='translateY(0)';this.style.borderColor='#fce7f3';this.style.boxShadow='0 10px 30px rgba(168,85,247,0.05)';">
                    <div style="font-size: 3.5rem; margin-bottom: 1rem; filter: drop-shadow(0 10px 10px rgba(0,0,0,0.1));">💻</div>
                    <h3 style="color: #4c1d95; font-size: 1.4rem;">Tech & Sciences</h3>
                </a>

                <a href="Admin/listeclubs.php?cat=social" style="text-decoration: none; background: white; padding: 2rem; border-radius: 24px; text-align: center; box-shadow: 0 10px 30px rgba(168,85,247,0.05); border: 1px solid #e9d5ff; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.borderColor='#d8b4fe';this.style.boxShadow='0 20px 40px rgba(168,85,247,0.15)';" onmouseout="this.style.transform='translateY(0)';this.style.borderColor='#e9d5ff';this.style.boxShadow='0 10px 30px rgba(168,85,247,0.05)';">
                    <div style="font-size: 3.5rem; margin-bottom: 1rem; filter: drop-shadow(0 10px 10px rgba(0,0,0,0.1));">🌍</div>
                    <h3 style="color: #4c1d95; font-size: 1.4rem;">Social & Écologie</h3>
                </a>
            </div>
        </div>
    </section>

    <!-- Section Comment ça marche -->
    <section class="section reveal">
        <div class="container">
            <h2 class="section-title">Comment <span>ça marche ?</span> 💡</h2>

            <div class="steps">
                <div class="step">
                    <div class="step-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="40" height="40">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3>1. Crée ton profil</h3>
                    <p>Inscris-toi avec ton adresse email étudiante et complète ton profil pour découvrir les clubs.</p>
                </div>

                <div class="step">
                    <div class="step-icon" style="color: #a855f7; border-color: #e9d5ff;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="40" height="40">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3>2. Trouve tes clubs</h3>
                    <p>Explore le catalogue, trouve tes prochaines passions étudiantes et rejoins les clubs d'un simple
                        clic.</p>
                </div>

                <div class="step">
                    <div class="step-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="40" height="40">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3>3. Participe & kiffe</h3>
                    <p>Reste informé des événements exclusifs, participe, et vis pleinement ton expérience étudiante.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#" class="logo">ClubSphere</a>
                <p>La plateforme dédiée à l'engagement étudiant et à la vie associative sur le campus.</p>
                <div class="social-links">
                    <a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg></a>
                    <a href="#"><svg fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                        </svg></a>
                    <a href="#"><svg fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                        </svg></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="Admin/listeclubs.php">Clubs</a></li>
                    <li><a href="Avis/events.php">Événements</a></li>
                    <li><a href="Avis/avis.php">Avis</a></li>
                    <li><a href="clubs.php">Clubs</a></li>
                    <li><a href="evenements.php">Événements</a></li>
                    <li><a href="#">À propos</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Légal</h4>
                <ul>
                    <li><a href="#">Mentions légales</a></li>
                    <li><a href="#">Politique de confidentialité</a></li>
                    <li><a href="#">Conditions d'utilisation</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#">Nous contacter</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Support étudiant</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 ClubSphere. Créé pour les étudiants avec beaucoup d'amour 💖</p>
        </div>
    </footer>

    <!-- Script pour les animations professionnelles -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Header scroll effect
            const header = document.getElementById('main-header');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });

            // 2. Intersection Observer pour les animations d'apparition (.reveal)
            const revealElements = document.querySelectorAll('.reveal');
            
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        // Optionnel: arrêter d'observer une fois apparu -> observer.unobserve(entry.target)
                    }
                });
            }, {
                root: null,
                threshold: 0.15,
                rootMargin: "0px 0px -50px 0px"
            });
            
            revealElements.forEach(el => revealObserver.observe(el));

            // 3. Animation des compteurs statistiques
            const counters = document.querySelectorAll('.count');
            const speed = 200; // Plus c'est bas, plus c'est rapide

            const animateCounters = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const updateCount = () => {
                            const target = +counter.getAttribute('data-target');
                            const count = +counter.innerText;
                            const inc = target / speed;

                            if (count < target) {
                                counter.innerText = Math.ceil(count + inc);
                                setTimeout(updateCount, 15);
                            } else {
                                counter.innerText = target;
                            }
                        };
                        updateCount();
                        observer.unobserve(counter); // Compter une seule fois
                    }
                    
                });
            };

            const counterObserver = new IntersectionObserver(animateCounters, {
                root: null,
                threshold: 0.5
            });

            counters.forEach(counter => counterObserver.observe(counter));
        });
    </script>
</body>

</html>