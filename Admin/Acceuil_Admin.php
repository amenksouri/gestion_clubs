<?php

// Accueil_Admin.php
session_start();
require '../Config/config.php';

?>
<?php
$total_membres = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$demandes = $pdo->query("SELECT COUNT(*) FROM club_members WHERE statut = 'en_attente'")->fetchColumn();

$events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();

$participants = $pdo->query("SELECT COUNT(*) FROM event_participants")->fetchColumn();

$demandes_sql = "
SELECT cm.id, cm.date_adhesion, cm.statut, u.nom, u.prenom, u.email, c.nom AS club_nom
FROM club_members cm
JOIN users u ON cm.user_id = u.id
JOIN clubs c ON cm.club_id = c.id
WHERE cm.statut = 'en_attente'
ORDER BY cm.date_adhesion DESC
";
$demandes_list = $pdo->query($demandes_sql)->fetchAll();

$events_sql = "
SELECT e.id, e.titre, e.description, e.date_debut, e.date_fin, e.lieu, GROUP_CONCAT(c.nom SEPARATOR ', ') AS club_nom
FROM events e
LEFT JOIN event_clubs ec ON e.id = ec.event_id
LEFT JOIN clubs c ON ec.club_id = c.id
GROUP BY e.id, e.titre, e.description, e.date_debut, e.date_fin, e.lieu
ORDER BY e.date_debut ASC
";
$events_list = $pdo->query($events_sql)->fetchAll(PDO::FETCH_ASSOC);

$membres_sql = "
SELECT cm.id, cm.date_adhesion, u.nom, u.prenom, u.email, c.nom AS club_nom
FROM club_members cm
JOIN users u ON cm.user_id = u.id
JOIN clubs c ON cm.club_id = c.id
WHERE cm.statut = 'accepte'
ORDER BY cm.date_adhesion DESC
";
$membres_list = $pdo->query($membres_sql)->fetchAll(PDO::FETCH_ASSOC);

$clubs_sql = "SELECT * FROM clubs ORDER BY created_at DESC";
$clubs_list = $pdo->query($clubs_sql)->fetchAll(PDO::FETCH_ASSOC);

// Gestion du profil admin
$admin_id = $_SESSION['user_id'] ?? 0;
$stmt_admin = $pdo->prepare("SELECT nom, prenom, email FROM users WHERE id = ?");
$stmt_admin->execute([$admin_id]);
$admin_info = $stmt_admin->fetch() ?: ['nom' => '', 'prenom' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_admin_profile') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET nom = ?, prenom = ?, email = ?, mot_de_passe = ? WHERE id = ?");
        $update->execute([$nom, $prenom, $email, $hashed, $admin_id]);
    } else {
        $update = $pdo->prepare("UPDATE users SET nom = ?, prenom = ?, email = ? WHERE id = ?");
        $update->execute([$nom, $prenom, $email, $admin_id]);
    }
    
    $_SESSION['user_name'] = $prenom;
    header("Location: Acceuil_Admin.php?profile_updated=1#mon-profil");
    exit();
}

$show_profile = isset($_GET['profile_updated']) ? 'mon-profil' : 'dashboard';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Administrateur - Gestion du Club</title>
    <!-- Fonts : Outfit est très moderne et élégante -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-accent: #6C63FF;
            --secondary-accent: #FF6584;
            --glass-bg: rgba(255, 255, 255, 0.65);
            --glass-border: rgba(255, 255, 255, 0.6);
            --text-dark: #2A2D34;
            --text-muted: #6B7280;
        }

        /* Arrière-plan animé (Mesh Gradient dynamique) */
        body {
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
            margin: 0;
            background-color: #fafafe;
            position: relative;
            z-index: 1;
            overflow-x: hidden;
        }

        body::before, body::after {
            content: '';
            position: fixed;
            width: 800px;
            height: 800px;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
            animation: floatOrb 20s infinite alternate ease-in-out;
        }

        body::before {
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.4), rgba(72, 198, 239, 0.4));
            top: -200px;
            left: -200px;
        }

        body::after {
            background: linear-gradient(135deg, rgba(255, 101, 132, 0.4), rgba(255, 175, 123, 0.4));
            bottom: -200px;
            right: -200px;
            animation-duration: 25s;
            animation-direction: alternate-reverse;
        }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(100px, 150px) scale(1.1); }
            100% { transform: translate(-50px, 50px) scale(0.9); }
        }

        /* Sidebar Glassmorphism Premium */
        .sidebar {
            width: 280px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.05);
            position: fixed;
            height: 100vh;
            padding: 30px 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
        }

        .sidebar .brand {
            font-size: 1.8rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 40px;
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-shadow: 0 4px 15px rgba(108, 99, 255, 0.15);
        }

        .sidebar a {
            color: var(--text-dark);
            text-decoration: none;
            padding: 16px 30px;
            display: block;
            transition: all 0.3s ease;
            font-weight: 600;
            border-radius: 0 40px 40px 0;
            margin-right: 20px;
            margin-bottom: 8px;
            position: relative;
            overflow: hidden;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, rgba(108, 99, 255, 0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.4s ease;
            z-index: -1;
        }

        .sidebar a:hover::before, .sidebar a.active::before {
            transform: translateX(0);
        }

        .sidebar a:hover, .sidebar a.active {
            color: var(--primary-accent);
            background-color: rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 25px rgba(108, 99, 255, 0.15);
            border-left: 4px solid var(--primary-accent);
        }

        .sidebar a i {
            width: 35px;
            font-size: 1.25em;
            transition: transform 0.3s ease;
        }

        .sidebar a:hover i, .sidebar a.active i {
            transform: scale(1.2);
            color: var(--primary-accent);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 50px;
        }
        
        /* Glassmorphism Header */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            padding: 15px 40px;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            border: 1px solid var(--glass-border);
            margin-bottom: 40px;
            position: sticky;
            top: 20px;
            z-index: 900;
        }

        /* Premium Cards */
        .card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            position: relative;
        }
        
        .card::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.08);
            background: rgba(255, 255, 255, 0.85);
        }
        
        .stat-card-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px auto;
            position: relative;
            z-index: 2;
        }
        
        /* Vibrant Degradés for Stats */
        .icon-users { 
            background: linear-gradient(135deg, #818CF8, #4F46E5); 
            color: white; 
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
        }
        .icon-clock { 
            background: linear-gradient(135deg, #FDE68A, #F59E0B); 
            color: white; 
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
        }
        .icon-calendar { 
            background: linear-gradient(135deg, #34D399, #059669); 
            color: white;
            box-shadow: 0 10px 20px rgba(5, 150, 105, 0.3);
        }
        .icon-check { 
            background: linear-gradient(135deg, #F472B6, #DB2777); 
            color: white;
            box-shadow: 0 10px 20px rgba(219, 39, 119, 0.3);
        }

        /* Banner Welcome Premium */
        .welcome-banner {
            background-color: var(--primary-accent);
            background-image: url('https://images.unsplash.com/photo-1557683316-973673baf926?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            border-radius: 30px;
            padding: 50px;
            color: white;
            position: relative;
            margin-bottom: 50px;
            box-shadow: 0 25px 50px rgba(108, 99, 255, 0.25);
            overflow: hidden;
        }
        
        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(42,45,52,0.8) 0%, rgba(108,99,255,0.6) 100%);
            backdrop-filter: blur(2px);
            z-index: 1;
        }

        .welcome-banner-content {
            position: relative;
            z-index: 2;
            animation: fadeInBody 1s ease-out;
        }

        /* Form elements */
        .form-control, .form-select {
            border-radius: 16px;
            border: 2px solid rgba(255,255,255,0.8);
            padding: 14px 20px;
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            color: var(--text-dark);
            font-weight: 500;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.15);
            background: white;
            transform: translateY(-2px);
        }

        /* Buttons Premium */
        .btn-custom {
            background: linear-gradient(135deg, var(--primary-accent), #837bff);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        .btn-custom::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: rgba(255,255,255,0.2);
            transform: rotate(45deg) translateY(100%);
            transition: transform 0.6s ease;
        }
        .btn-custom:hover::after {
            transform: rotate(45deg) translateY(-100%);
        }
        .btn-custom:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 30px rgba(108, 99, 255, 0.4);
            color: white;
        }

        .btn-outline-custom {
            border: 2px solid var(--primary-accent);
            color: var(--primary-accent);
            border-radius: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
        }
        .btn-outline-custom:hover {
            background: var(--primary-accent);
            color: white;
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.3);
            transform: translateY(-2px);
        }

        /* Badges Premium */
        .badge-pending { 
            background: linear-gradient(135deg, #FDE68A, #FCD34D); 
            color: #92400E; 
            padding: 8px 16px; 
            border-radius: 30px; 
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(252, 211, 77, 0.3);
        }
        .badge-approved { 
            background: linear-gradient(135deg, #A7F3D0, #6EE7B7); 
            color: #065F46; 
            padding: 8px 16px; 
            border-radius: 30px; 
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(110, 231, 183, 0.3);
        }
        
        .section-panel {
            display: none;
            animation: fadeInBody 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .section-panel.active {
            display: block;
        }

        @keyframes fadeInBody {
            from { opacity: 0; transform: translateY(30px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Avatars in tables */
        .table-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 2px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .table-avatar:hover {
            transform: scale(1.1);
        }
        
        /* Table Styling Premium */
        .table {
            background: transparent;
            border-collapse: separate;
            border-spacing: 0 15px;
        }
        table tbody tr {
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            position: relative;
            overflow: hidden;
        }
        /* Effet brillant survol de ligne */
        table tbody tr::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
            transform: skewX(-20deg);
            transition: all 0.6s ease;
            pointer-events: none;
        }
        table tbody tr:hover::after {
            left: 150%;
        }

        table tbody tr td:first-child { border-top-left-radius: 20px; border-bottom-left-radius: 20px; }
        table tbody tr td:last-child { border-top-right-radius: 20px; border-bottom-right-radius: 20px; }

        table tbody tr:hover {
            background: white;
            transform: scale(1.02) translateX(5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.06);
            z-index: 10;
            position: relative;
        }
        .table>:not(caption)>*>* {
            border-bottom-width: 0;
            padding: 1.2rem 1rem;
            vertical-align: middle;
        }
        
        /* Creative Elements pour les Tableaux */
        .avatar-container {
            position: relative;
            display: inline-block;
        }
        .status-dot {
            position: absolute;
            bottom: 2px;
            right: 12px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid white;
            z-index: 2;
        }
        .dot-online { background-color: #10B981; box-shadow: 0 0 8px rgba(16, 185, 129, 0.8); }
        .dot-pending { background-color: #F59E0B; animation: pulsePending 2s infinite; }
        
        @keyframes pulsePending {
            0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
            100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }

        /* Boutons d'Action Créatifs */
        .action-pill {
            background: rgba(255,255,255,0.6);
            border-radius: 30px;
            padding: 5px;
            display: inline-flex;
            gap: 5px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .action-pill:hover {
            background: white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transform: scale(1.05);
        }
        .btn-action-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-action-icon.success { background: #D1FAE5; color: #059669; }
        .btn-action-icon.success:hover { background: #10B981; color: white; transform: rotate(15deg) scale(1.1); box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4); }
        
        .btn-action-icon.danger { background: #FEE2E2; color: #EF4444; }
        .btn-action-icon.danger:hover { background: #EF4444; color: white; transform: rotate(-15deg) scale(1.1); box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4); }
        
        /* Tooltip style */
        .creative-tooltip {
            position: relative;
        }
        .creative-tooltip::before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 110%;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background: var(--text-dark);
            color: white;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
            white-space: nowrap;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .creative-tooltip:hover::before {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(108, 99, 255, 0.3); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(108, 99, 255, 0.6); }
        /* Creative Timeline Calendar CSS */
        .timeline-creative-wrapper {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            padding: 30px;
            height: 100%;
        }

        .timeline-creative { position: relative; padding-left: 20px; }
        .timeline-creative::before { content: ''; position: absolute; left: 39px; top: 10px; bottom: 10px; width: 2px; background: rgba(108, 99, 255, 0.2); }
        
        .timeline-item { 
            display: flex; align-items: flex-start; margin-bottom: 25px; 
            position: relative; z-index: 2; transition: transform 0.3s; cursor: pointer; 
        }
        .timeline-item:hover { transform: translateX(10px); }
        .timeline-item:last-child { margin-bottom: 0; }
        
        .t-icon { 
            width: 40px; height: 40px; border-radius: 50%; display: flex; 
            align-items: center; justify-content: center; font-size: 1rem; 
            margin-right: 20px; border: 4px solid white; box-shadow: 0 3px 10px rgba(0,0,0,0.1); flex-shrink: 0; 
        }
        
        .t-content { 
            background: rgba(255,255,255,0.9); padding: 15px 20px; border-radius: 15px; 
            width: 100%; border: 1px solid var(--glass-border); box-shadow: 0 5px 15px rgba(0,0,0,0.02); 
            transition: all 0.3s ease;
        }
        .timeline-item:hover .t-content { box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

        .timeline-item.current .t-content { 
            border: 2px solid var(--primary-accent); box-shadow: 0 10px 25px rgba(108, 99, 255, 0.15); 
        }
        
        .pulse-primary { animation: pulseIcon 2s infinite; }
        @keyframes pulseIcon { 
            0% { box-shadow: 0 0 0 0 rgba(108, 99, 255, 0.5); } 
            70% { box-shadow: 0 0 0 10px rgba(108, 99, 255, 0); } 
            100% { box-shadow: 0 0 0 0 rgba(108, 99, 255, 0); } 
        }
        
        /* Floating animations for the featured card */
        .floating-element { animation: floatBox 6s ease-in-out infinite; }
        @keyframes floatBox { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-shapes"></i> AdminClub
        </div>
        <a href="#dashboard" id="nav-dashboard" class="nav-link <?= $show_profile === 'dashboard' ? 'active' : '' ?>" onclick="showSection('dashboard', this)"><i class="fa-solid fa-house-chimney"></i> Tableau de bord</a>
        <a href="#mon-profil" id="nav-mon-profil" class="nav-link <?= $show_profile === 'mon-profil' ? 'active' : '' ?>" onclick="showSection('mon-profil', this)"><i class="fa-solid fa-user-shield"></i> Mon Profil</a>
        <a href="#info-club" id="nav-info-club" class="nav-link" onclick="showSection('info-club', this)"><i class="fa-solid fa-star"></i> Infos du Club</a>
        <a href="#demandes" id="nav-demandes" class="nav-link" onclick="showSection('demandes', this)"><i class="fa-solid fa-user-plus"></i> Demandes</a>
        <a href="#membres" id="nav-membres" class="nav-link" onclick="showSection('membres', this)"><i class="fa-solid fa-user-group"></i> Membres</a>
        <a href="#evenements" id="nav-evenements" class="nav-link" onclick="showSection('evenements', this)"><i class="fa-solid fa-calendar-day"></i> Événements</a>
        <!-- <a href="#participants" class="nav-link" onclick="showSection('participants', this)"><i class="fa-solid fa-list-check"></i> Participants</a> -->
        <div style="position: absolute; bottom: 30px; width: 100%;">
            <a href="../Auth/logout.php" class="nav-link btn-logout d-flex justify-content-center align-items-center gap-2" style="background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%); color: white !important; border-radius: 16px; padding: 14px; margin: 0 20px; box-shadow: 0 5px 15px rgba(255, 117, 140, 0.3); font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Déconnexion
            </a>
            <style>
                .btn-logout:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 8px 20px rgba(255, 117, 140, 0.5) !important;
                    background: linear-gradient(135deg, #ff4d6d 0%, #ff758c 100%) !important;
                }
            </style>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Header Top -->
        <div class="header-top">
            <h5 class="mb-0 fw-bold" style="color: #6366F1;">Espace de Gestion</h5>
            <div class="user-profile d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-bold fs-6"><?= htmlspecialchars($admin_info['prenom'] . ' ' . $admin_info['nom']) ?></div>
                    <div class="text-muted" style="font-size: 0.8rem;">Administrateur</div>
                </div>
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($admin_info['prenom'] . ' ' . $admin_info['nom']) ?>&background=random" alt="Profile" class="rounded-circle shadow-sm" width="45" height="45" style="object-fit: cover;">
            </div>
        </div>

        <!-- Section: Tableau de bord -->
        <div id="dashboard" class="section-panel <?= $show_profile === 'dashboard' ? 'active' : '' ?>">
            
            <div class="welcome-banner">
                <div class="welcome-banner-content">
                    <h2 class="fw-bold">Bonjour, Admin ! 👋</h2>
                    <p class="mb-0 fs-5">Voici un résumé de ce qui se passe dans votre club aujourd'hui.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <div class="stat-card-icon icon-users">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3 class="fw-bold mb-1"><?php echo $total_membres; ?></h3>
                        <p class="text-muted mb-0 fw-medium">Membres Actifs</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <div class="stat-card-icon icon-clock">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                       <h3 class="fw-bold mb-1"><?php echo $demandes; ?></h3>
                        <p class="text-muted mb-0 fw-medium">Demandes attente</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <div class="stat-card-icon icon-calendar">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3 class="fw-bold mb-1"><?php echo $events; ?></h3>
                        <p class="text-muted mb-0 fw-medium">Événements</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <div class="stat-card-icon icon-check">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <h3 class="fw-bold mb-1"><?php echo $participants; ?></h3>
                        <p class="text-muted mb-0 fw-medium">Inscriptions</p>
                    </div>
                </div>
            </div>

            
        </div>

        <!-- Section: Mon Profil -->
        <div id="mon-profil" class="section-panel <?= $show_profile === 'mon-profil' ? 'active' : '' ?>">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Mon Profil</h3>
            </div>
            
            <?php if(isset($_GET['profile_updated'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ✅ Profil mis à jour avec succès.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card p-4 shadow-sm border-0" style="background: rgba(255,255,255,0.85); backdrop-filter: blur(20px); max-width: 600px;">
                <form method="POST" action="Acceuil_Admin.php">
                    <input type="hidden" name="action" value="update_admin_profile">
                    
                    <div class="text-center mb-4">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($admin_info['prenom'] . ' ' . $admin_info['nom']) ?>&background=random&size=100" class="rounded-circle shadow-sm mb-3" style="border: 4px solid white;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($admin_info['prenom']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Nom</label>
                        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($admin_info['nom']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($admin_info['email']) ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Nouveau mot de passe <small class="text-muted fw-normal">(Optionnel)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="Laissez vide pour ne pas modifier">
                    </div>
                    
                    <button type="submit" class="btn btn-custom w-100">Enregistrer les modifications</button>
                </form>
            </div>
        </div>

        <!-- Section: Infos du Club -->
        <div id="info-club" class="section-panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Gestion des Clubs</h3>
                <a href="ajouterCLB.php" class="btn btn-custom shadow"><i class="fa-solid fa-plus me-2"></i> Ajouter un Club</a>
            </div>
            <div class="card p-3 shadow-sm border-0" style="background: rgba(255,255,255,0.7); backdrop-filter: blur(20px);">
                <div class="card-body">
                    <table class="table table-borderless align-middle">
                        <thead style="border-bottom: 2px solid rgba(108, 99, 255, 0.2);">
                            <tr>
                                <th>Logo & Nom</th>
                                <th>Description</th>
                                <th>Date Création</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clubs_list as $club): ?>
                                <?php
                                // Obtenir les membres pour ce club spécifique
                                $stmt_m = $pdo->prepare("SELECT u.nom, u.prenom, u.email FROM club_members cm JOIN users u ON cm.user_id = u.id WHERE cm.club_id = ? AND cm.statut = 'accepte'");
                                $stmt_m->execute([$club['id']]);
                                $club_membres = $stmt_m->fetchAll(PDO::FETCH_ASSOC);
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-container">
                                                <?php if (!empty($club['logo'])): ?>
                                                    <img src="<?= htmlspecialchars($club['logo']) ?>" class="table-avatar" style="border-radius: 10px;">
                                                <?php else: ?>
                                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($club['nom']) ?>&background=random" class="table-avatar" style="border-radius: 10px;">
                                                <?php endif; ?>
                                            </div>
                                            <div class="ms-3">
                                                <span class="fw-bold d-block text-dark"><?= htmlspecialchars($club['nom']) ?></span>
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1"><i class="fa-solid fa-users me-1"></i> <?= count($club_membres) ?> membres</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="text-muted small"><?= htmlspecialchars(substr($club['description'] ?? '', 0, 50)) ?>...</span></td>
                                    <td><span class="text-muted fw-bold"><?= date('d M Y', strtotime($club['created_at'])) ?></span></td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button class="btn btn-sm btn-info text-white rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalClub<?= $club['id'] ?>" title="Voir Membres"><i class="fa-solid fa-users"></i></button>
                                            <a href="modifierCLB.php?id=<?= $club['id'] ?>" class="btn btn-sm btn-light text-primary rounded-pill shadow-sm" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                                            <a href="supprimerCLb.php?id=<?= $club['id'] ?>" class="btn btn-sm btn-light text-danger rounded-pill shadow-sm" title="Supprimer" onclick="return confirm('Supprimer ce club ?');"><i class="fa-solid fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section: Demandes d'adhésion -->
        <div id="demandes" class="section-panel">
            <h3 class="mb-4 fw-bold">Nouvelles adhésions</h3>
            <div class="card p-3">
                <div class="card-body">
                    <table class="table table-borderless align-middle">
                        <thead style="border-bottom: 2px solid #eee;">
                            <tr>
                                <th>Étudiant</th>
                                <th>Email</th>
                                <th>Date de demande</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($demandes_list) > 0): ?>
                                <?php foreach($demandes_list as $demande): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-container creative-tooltip" data-tooltip="Candidat pour <?= htmlspecialchars($demande['club_nom']) ?>">
                                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($demande['prenom'] . ' ' . $demande['nom']) ?>&background=random" class="table-avatar">
                                                <span class="status-dot dot-pending"></span>
                                            </div>
                                            <div>
                                                <span class="fw-bold d-block text-dark"><?= htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']) ?></span>
                                                <small class="text-muted"><i class="fa-solid fa-shapes me-1"></i><?= htmlspecialchars($demande['club_nom']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="text-secondary fw-medium"><?= htmlspecialchars($demande['email']) ?></span></td>
                                    <td><span class="badge bg-light text-dark fw-bold border"><i class="fa-regular fa-clock me-1"></i> <?= date('d M Y', strtotime($demande['date_adhesion'])) ?></span></td>
                                    <td><span class="badge-pending"><i class="fa-solid fa-spinner fa-spin-pulse me-1"></i> En attente</span></td>
                                    <td class="text-end">
                                        <div class="action-pill">
                                            <a href="traiter_demande.php?id=<?= $demande['id'] ?>&action=accepte" class="btn-action-icon success creative-tooltip text-decoration-none" data-tooltip="Accepter"><i class="fa-solid fa-check"></i></a>
                                            <a href="traiter_demande.php?id=<?= $demande['id'] ?>&action=refuse" class="btn-action-icon danger creative-tooltip text-decoration-none" data-tooltip="Refuser"><i class="fa-solid fa-xmark"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Aucune demande d'adhésion en attente.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section: Membres du Club -->
        <div id="membres" class="section-panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">L'équipe des Clubs</h3>
                <div class="search-box" style="width: 300px;">
                    <input type="text" id="searchMembres" class="form-control rounded-pill px-4" placeholder="Rechercher (Nom ou Club)...">
                </div>
            </div>
            <div class="card p-3 shadow-sm border-0" style="background: rgba(255,255,255,0.7); backdrop-filter: blur(20px);">
                <div class="card-body">
                    <table class="table table-borderless align-middle" id="membresTable">
                        <thead style="border-bottom: 2px solid rgba(108, 99, 255, 0.2);">
                            <tr>
                                <th>Membre</th>
                                <th>Email</th>
                                <th>Club</th>
                                <th>Date d'adhésion</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($membres_list) > 0): ?>
                                <?php foreach($membres_list as $membre): ?>
                                <tr class="membre-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-container creative-tooltip" data-tooltip="Membre Actif">
                                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($membre['prenom'] . ' ' . $membre['nom']) ?>&background=random" class="table-avatar">
                                                <span class="status-dot dot-online"></span>
                                            </div>
                                            <div>
                                                <span class="fw-bold d-block text-dark searchable-nom"><?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><a href="mailto:<?= htmlspecialchars($membre['email']) ?>" class="text-primary text-decoration-none fw-medium"><i class="fa-regular fa-envelope me-1"></i> <?= htmlspecialchars($membre['email']) ?></a></td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 searchable-club"><i class="fa-solid fa-shapes me-1"></i> <?= htmlspecialchars($membre['club_nom']) ?></span></td>
                                    <td><span class="text-muted fw-bold"><?= date('d M Y', strtotime($membre['date_adhesion'])) ?></span></td>
                                    <td class="text-end">
                                        <div class="action-pill">
                                            <button class="btn-action-icon danger creative-tooltip" data-tooltip="Retirer du club" onclick="if(confirm('Retirer ce membre ?')) window.location.href='traiter_demande.php?id=<?= $membre['id'] ?>&action=refuse'"><i class="fa-solid fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Aucun membre trouvé.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section: Événements -->
        <div id="evenements" class="section-panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0 fw-bold">Calendrier des Événements</h3>
                <a href="ajouter_event.php" class="btn btn-custom shadow"><i class="fa-solid fa-plus me-2"></i> Nouvel Événement</a>
            </div>
            
            <div class="row">
                <?php if(count($events_list) > 0): ?>
                    <?php foreach($events_list as $ev): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 p-2 shadow-sm" style="border-radius: 20px; background: rgba(255,255,255,0.8);">
                            <div class="card-body mt-2 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-purple text-dark" style="background:#C8B6FF;"><?= htmlspecialchars($ev['club_nom'] ?? 'Général') ?></span>
                                    <small class="text-muted"><i class="fa-solid fa-calendar me-1"></i> <?= date('d M Y', strtotime($ev['date_debut'])) ?></small>
                                </div>
                                <h5 class="card-title fw-bold mt-2"><?= htmlspecialchars($ev['titre']) ?></h5>
                                <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars($ev['description']) ?></p>
                                <div class="d-flex gap-2 mt-auto pt-3">
                                    <a href="modifier_event.php?id=<?= $ev['id'] ?>" class="btn btn-light flex-grow-1 fw-bold text-secondary rounded-pill"><i class="fa-solid fa-pen"></i> Éditer</a>
                                    <a href="supprimer_event.php?id=<?= $ev['id'] ?>" onclick="return confirm('Confirmer la suppression ?');" class="btn btn-light text-danger rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted py-5">
                        <i class="fa-solid fa-calendar-xmark mb-3" style="font-size: 3rem; color: #ccc;"></i>
                        <h5>Aucun événement programmé.</h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Section: Participants -->
        <div id="participants" class="section-panel">
            <h3 class="mb-4 fw-bold">Présence aux Événements</h3>
            <div class="card p-3">
                <div class="card-body">
                    <div class="row mb-4 align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted mb-2">Sélectionnez l'événement :</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-calendar-day text-muted"></i></span>
                                <select class="form-select border-start-0 ps-0 shadow-none">
                                    <option>Hackathon 2026</option>
                                    <option>Atelier Cybersécurité</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle">
                            <thead style="border-bottom: 2px solid #eee;">
                                <tr>
                                    <th>Participant</th>
                                    <th>Email</th>
                                    <th>Inscription</th>
                                    <th class="text-center">Présence (Check-in)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://i.pravatar.cc/150?img=12" class="table-avatar">
                                            <span class="fw-bold">Yassine Benali</span>
                                        </div>
                                    </td>
                                    <td>yassine@univ.dz</td>
                                    <td>10 Avril 2026</td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch" checked style="width: 40px; height: 20px;">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://i.pravatar.cc/150?img=20" class="table-avatar">
                                            <span class="fw-bold">Lina Cherif</span>
                                        </div>
                                    </td>
                                    <td>lina@univ.dz</td>
                                    <td>11 Avril 2026</td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch" style="width: 40px; height: 20px;">
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Modals (Placed at bottom of body to avoid z-index and backdrop issues) -->
    <?php foreach ($clubs_list as $club): ?>
        <?php
        $stmt_m = $pdo->prepare("SELECT u.nom, u.prenom, u.email FROM club_members cm JOIN users u ON cm.user_id = u.id WHERE cm.club_id = ? AND cm.statut = 'accepte'");
        $stmt_m->execute([$club['id']]);
        $club_membres = $stmt_m->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="modal fade" id="modalClub<?= $club['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content" style="border-radius: 20px; border: none;">
                    <div class="modal-header border-0 pb-0 mt-3 mx-3">
                        <h5 class="modal-title fw-bold fs-4">Membres - <?= htmlspecialchars($club['nom']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 pt-4 pb-4">
                        <?php if (count($club_membres) > 0): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach($club_membres as $cm): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($cm['prenom'] . ' ' . $cm['nom']) ?>&background=random&size=40" class="rounded-circle me-3">
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($cm['prenom'] . ' ' . $cm['nom']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($cm['email']) ?></small>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="fa-solid fa-user-slash fs-1 mb-3" style="color:#ddd;"></i>
                                <p>Aucun membre affecté pour le moment.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Bootstrap JS (bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Navigation Logic -->
    <script>
        function showSection(sectionId, element) {
            // Hide all sections
            document.querySelectorAll('.section-panel').forEach(function(panel) {
                panel.classList.remove('active');
            });
            // Show target section
            document.getElementById(sectionId).classList.add('active');
            
            // Update active state on sidebar links
            document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
                link.classList.remove('active');
            });
            element.classList.add('active');
        }

        // Search Filter for Membres
        const searchInput = document.getElementById('searchMembres');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const term = this.value.toLowerCase();
                const rows = document.querySelectorAll('.membre-row');
                
                rows.forEach(row => {
                    const nom = row.querySelector('.searchable-nom').textContent.toLowerCase();
                    const club = row.querySelector('.searchable-club').textContent.toLowerCase();
                    
                    if (nom.includes(term) || club.includes(term)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

    </script>
</body>
</html>
