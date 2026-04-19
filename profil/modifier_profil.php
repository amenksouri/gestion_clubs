<?php 
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../Auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Get current user info
$stmt = $pdo->prepare("SELECT nom, prenom, email, role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: ../Auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom    = trim($_POST['nom'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($prenom) && !empty($nom) && !empty($email)) {
        // Mettre à jour avec ou sans mot de passe
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET nom = ?, prenom = ?, email = ?, mot_de_passe = ? WHERE id = ?");
            $update->execute([$nom, $prenom, $email, $hashed, $user_id]);
        } else {
            $update = $pdo->prepare("UPDATE users SET nom = ?, prenom = ?, email = ? WHERE id = ?");
            $update->execute([$nom, $prenom, $email, $user_id]);
        }
        
        // Mettre à jour la variable de session si nécessaire
        $_SESSION['user'] = $prenom;
        $_SESSION['user_name'] = $prenom;
        
        $message = "<div class='alert alert-success'>✅ Profil mis à jour avec succès.</div>";
        
        // Rafraîchir les données
        $user['nom'] = $nom;
        $user['prenom'] = $prenom;
        $user['email'] = $email;
    } else {
        $message = "<div class='alert alert-danger'>❌ Veuillez remplir les champs obligatoires (Prénom, Nom, Email).</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Mon Profil</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Outfit', sans-serif;
    background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.form-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(15px);
    border-radius: 30px;
    padding: 40px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
h2 {
    font-weight: 700;
    color: #6d28d9;
    text-align: center;
    margin-bottom: 30px;
}
.form-control {
    border-radius: 15px;
    padding: 12px 20px;
    border: 2px solid #eee;
    transition: all 0.3s;
}
.form-control:focus {
    border-color: #a855f7;
    box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.1);
}
.btn-save {
    background: linear-gradient(135deg, #a855f7, #ec4899);
    color: white;
    border: none;
    border-radius: 30px;
    padding: 12px 30px;
    font-weight: 600;
    width: 100%;
    box-shadow: 0 10px 25px rgba(168,85,247,0.4);
    transition: 0.3s;
    margin-top: 15px;
}
.btn-save:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 15px 35px rgba(236,72,153,0.5);
    color: white;
}
.btn-cancel {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #6b7280;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
.btn-cancel:hover {
    color: #ec4899;
}
</style>
</head>
<body>

<div class="form-card">
    <h2>Modifier mon profil</h2>
    
    <?= $message ?>
    
    <form method="POST" action="modifier_profil.php">
        <div class="mb-3">
            <label class="form-label fw-bold text-secondary">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($user['prenom']) ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold text-secondary">Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']) ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold text-secondary">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary">Nouveau mot de passe <small class="text-muted fw-normal">(Optionnel)</small></label>
            <input type="password" name="password" class="form-control" placeholder="Laissez vide pour ne pas modifier">
        </div>
        
        <button type="submit" class="btn-save">Enregistrer les modifications</button>
        <?php if($user['role'] === 'admin'): ?>
            <a href="../Admin/Acceuil_Admin.php" class="btn-cancel">Annuler et retourner à l'accueil</a>
        <?php else: ?>
            <a href="profil.php" class="btn-cancel">Annuler et retourner au profil</a>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
