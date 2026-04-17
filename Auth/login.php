<?php
session_start();
require '../Config/config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email && $password) {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['user'] = $user['prenom'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['prenom'];
            $_SESSION['user_role'] = $user['role'];
            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: ../Admin/Acceuil_Admin.php");
            } else {
                header("Location: ../index.php");
            }
            exit();

        } else {
            $message = "❌ Email ou mot de passe incorrect";
        }

    } else {
        $message = "❌ Remplir tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>

/* FIX écran كامل */
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    overflow-x: hidden;
}

/* BACKGROUND FULL */
body {
    font-family: 'Outfit', sans-serif;
    background: linear-gradient(135deg,#f472b6,#a855f7);
}

/* NAVBAR */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 40px;
}

/* LOGO */
.logo {
    font-size: 32px;
    font-weight: 800;
    background: linear-gradient(90deg,#ff4ecd,#7c3aed,#3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* bouton accueil */
.home-btn {
    background: linear-gradient(135deg,#ec4899,#db2777);
    color: white;
    padding: 10px 18px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
}

/* CENTER BOX */
.center {
    height: calc(100vh - 80px);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.login-box {
    background: white;
    padding: 35px;
    border-radius: 20px;
    width: 380px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease;
}

/* animation */
@keyframes fadeIn {
    from {opacity:0; transform:translateY(20px);}
    to {opacity:1; transform:translateY(0);}
}

/* TEXT */
h2 {
    margin-bottom: 5px;
}

.subtitle {
    color: gray;
    margin-bottom: 20px;
}

/* INPUT */
.input {
    width: 100%;
    padding: 14px;
    margin-bottom: 15px;
    border: 2px solid #f472b6;
    border-radius: 10px;
    font-size: 15px;
}

/* BUTTON */
button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg,#ec4899,#db2777);
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #be185d;
}

/* message */
.message {
    color: red;
    margin-bottom: 10px;
}

/* link */
.link {
    text-align: center;
    margin-top: 15px;
}

.link a {
    color: #ec4899;
    text-decoration: none;
    font-weight: 600;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="top-bar">
    <div class="logo">ClubSphere</div>
    <a href="../index.php" class="home-btn">Accueil</a>
</div>

<!-- CENTER -->
<div class="center">

<div class="login-box">

<h2>Connexion</h2>
<p class="subtitle">Accéder à votre espace personnel</p>

<?php if($message) echo "<div class='message'>$message</div>"; ?>

<form method="POST">

<input type="email" name="email" placeholder="E-mail" class="input" required>

<input type="password" name="password" placeholder="Mot de passe" class="input" required>

<button type="submit">🔐 Se connecter</button>

</form>

<div class="link">
    Pas encore inscrit ? <a href="inscrire.php">Créer un compte</a>
</div>

</div>

</div>

</body>
</html>