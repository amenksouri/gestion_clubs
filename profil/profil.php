<?php 
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../Auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$stmt = $pdo->prepare("SELECT nom, prenom, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: ../Auth/login.php");
    exit();
}

// Get user's clubs
$stmt_clubs = $pdo->prepare("SELECT c.nom FROM club_members cm JOIN clubs c ON cm.club_id = c.id WHERE cm.user_id = ? AND cm.statut = 'accepte'");
$stmt_clubs->execute([$user_id]);
$clubs = $stmt_clubs->fetchAll(PDO::FETCH_COLUMN);

// Get user's events
$stmt_events = $pdo->prepare("SELECT e.titre FROM event_participants ep JOIN events e ON ep.event_id = e.id WHERE ep.user_id = ?");
$stmt_events->execute([$user_id]);
$events = $stmt_events->fetchAll(PDO::FETCH_COLUMN);

$etudiant = [
    "nom" => $user['nom'],
    "prenom" => $user['prenom'],
    "email" => $user['email'],
    "phone" => "Non renseigné", // Pas de numéro de téléphone dans la base de données
    "clubs" => $clubs,
    "events" => $events
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon Profil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* BACKGROUND GIRLY */
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#fbc2eb,#a6c1ee);
    min-height:100vh;
}

/* CARD GLASS */
.profile-card{
    max-width:800px;
    margin:auto;
    margin-top:60px;
    padding:40px;
    border-radius:30px;
    background:rgba(255,255,255,0.25);
    backdrop-filter:blur(15px);
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
    text-align:center;
}

/* IMAGE */
.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    border:4px solid white;
    margin-bottom:15px;
}

/* TITRE */
h2{
    font-weight:700;
    color:#6d28d9;
}

/* INFO */
.info{
    background:white;
    padding:15px;
    border-radius:15px;
    margin:10px 0;
    text-align:left;
}

/* LIST */
.list{
    margin-top:15px;
}

.list-item{
    background:white;
    padding:12px;
    border-radius:15px;
    margin-bottom:8px;
    transition:0.3s;
}

.list-item:hover{
    background:#f0abfc;
    color:white;
    transform:scale(1.05);
}

/* BUTTON */
.btn-retour{
    display:inline-block; /* 🔥 IMPORTANT */
    margin-top:20px;
    border-radius:30px;
    padding:12px 30px;
    background:linear-gradient(135deg,#a855f7,#ec4899);
    color:white;
    text-decoration:none; /* enlève underline */
    font-weight:600;
    box-shadow:0 10px 25px rgba(168,85,247,0.4);
    transition:0.3s;
}

.btn-retour:hover{
    transform:translateY(-3px) scale(1.05);
    box-shadow:0 15px 35px rgba(236,72,153,0.5);
}

</style>
</head>

<body>

<div class="profile-card">

<img src="https://i.pravatar.cc/150?img=5" class="profile-img">

<h2><?php echo $etudiant['prenom']." ".$etudiant['nom']; ?></h2>

<div class="info">📧 Email : <?php echo $etudiant['email']; ?></div>
<div class="info">📱 Téléphone : <?php echo $etudiant['phone']; ?></div>

<!-- CLUBS -->
<h4 class="mt-4">🎓 Mes Clubs</h4>
<div class="list">
<?php foreach($etudiant['clubs'] as $club){
    echo "<div class='list-item'>💜 $club</div>";
} ?>
</div>

<!-- EVENTS -->
<h4 class="mt-4">📅 Mes Events</h4>
<div class="list">
<?php foreach($etudiant['events'] as $event){
    echo "<div class='list-item'>✨ $event</div>";
} ?>
</div>

<div style="display: flex; gap: 10px; justify-content: center; margin-top: 20px;">
    <a href="../index.php" class="btn-retour" style="margin-top: 0;">⬅ Retour</a>
    <a href="modifier_profil.php" class="btn-retour" style="margin-top: 0; background: linear-gradient(135deg, #38bdf8, #818cf8);">✏️ Modifier</a>
</div>

</div>

</body>
</html>