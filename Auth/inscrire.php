<?php
session_start();
require '../Config/config.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom    = trim($_POST['nom'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $dob    = $_POST['dob'] ?? '';
    $phone  = trim($_POST['phone'] ?? '');

    if (!empty($prenom) && !empty($nom) && !empty($email) && !empty($password) && !empty($dob) && !empty($phone)) {
        // Vérifier si l'email est déjà utilisé
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $message = "<div class='error-msg'>❌ Cet email est déjà utilisé. <a href='login.php'>Se connecter</a></div>";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'etudiant')");
            $stmt->execute([$nom, $prenom, $email, $hashed]);
            // Auto-login après inscription
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user'] = $prenom;
            $_SESSION['user_name'] = $prenom;
            $message = "<div class='success-msg'>✅ Inscription réussie ! Bienvenue $prenom. <br><a href='../index.php'>Retour à l'accueil</a></div>";
        }
    } else {
        $message = "<div class='error-msg'>❌ Veuillez remplir tous les champs.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire - ClubSphere</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #fdf2f8;
            --text-color: #4c1d95;
            --text-muted: #7e22ce;
            --primary-color: #f472b6;
            --primary-hover: #db2777;
            --accent-color: #a855f7;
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image:
                url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=2070&auto=format&fit=crop'),
                linear-gradient(135deg, rgba(168, 85, 247, 0.9), rgba(236, 72, 153, 0.9));
            background-blend-mode: overlay;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 2rem;
        }

        .auth-container {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0,0,0,0.2), inset 0 0 0 1px rgba(255,255,255,0.3);
            animation: formAppear 0.8s cubic-bezier(0.5, 0, 0, 1) forwards;
        }

        @keyframes formAppear {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .auth-info {
            padding: 4rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
        }

        .auth-info-bg {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(76, 29, 149, 0.85), rgba(236, 72, 153, 0.75));
            z-index: -1;
        }

        .logo-link {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
            margin-bottom: 2rem;
            display: inline-block;
            letter-spacing: -1px;
        }

        .auth-info h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.1;
            text-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .auth-info p {
            font-size: 1.15rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .auth-features {
            list-style: none;
        }

        .auth-features li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.05rem;
            font-weight: 500;
        }

        .auth-features svg {
            width: 24px;
            height: 24px;
            color: #fbcfe8;
        }

        .auth-form-wrapper {
            background: white;
            padding: 4rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form-wrapper h3 {
            font-size: 2rem;
            color: #4c1d95;
            margin-bottom: 0.5rem;
            font-weight: 800;
        }

        .auth-form-wrapper p {
            color: var(--text-muted);
            margin-bottom: 2.5rem;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #6b21a8;
            font-size: 0.95rem;
        }

        .input-group input {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid #fce7f3;
            border-radius: 16px;
            font-size: 1rem;
            color: var(--text-color);
            background: #fafafa;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 4px rgba(244, 114, 182, 0.15);
        }

        .btn-submit {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, #f472b6, #ec4899);
            color: white;
            border: none;
            border-radius: 99px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(236, 72, 153, 0.25);
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(236, 72, 153, 0.35);
            background: linear-gradient(135deg, #ec4899, #db2777);
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .login-link a {
            color: #a855f7;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color: #9333ea;
        }

        .success-msg {
            background: #dcfce7;
            color: #166534;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid #bbf7d0;
            font-weight: 500;
            text-align: center;
            animation: formAppear 0.5s ease forwards;
        }

        .success-msg a {
            color: #15803d;
            font-weight: 700;
            text-decoration: underline;
        }

        .error-msg {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid #fecaca;
            font-weight: 500;
        }

        /* Animated Abstract Background */
        .abstract-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            animation: moveShape 25s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
        }

        .shape.pink { background: #f472b6; width: 400px; height: 400px; top: -10%; left: -10%; animation-duration: 20s; }
        .shape.purple { background: #a855f7; width: 550px; height: 550px; bottom: -20%; right: -10%; animation-duration: 24s; animation-delay: -5s; }
        .shape.blue { background: #38bdf8; width: 350px; height: 350px; top: 40%; left: 30%; animation-duration: 28s; animation-delay: -10s; }

        @keyframes moveShape {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(100px, 150px) scale(1.1); }
            100% { transform: translate(-50px, 50px) scale(0.9); }
        }

        .auth-container {
            z-index: 10;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .auth-container {
                grid-template-columns: 1fr;
            }
            .auth-info {
                padding: 3rem 2rem;
                text-align: center;
            }
            .auth-features {
                display: none;
            }
            .auth-form-wrapper {
                padding: 3rem 2rem;
            }
        }

        @media (max-width: 600px) {
            .input-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .auth-info h2 {
                font-size: 2.2rem;
            }
        }
        .btn-retour {
            display: inline-block;
           margin-bottom: 1.5rem;
           color: #a855f7;
          font-weight: 600;
         text-decoration: none;
          transition: all 0.3s;
        }

       .btn-retour:hover {
       color: #ec4899;
       transform: translateX(-5px);
       }   
    </style>
</head>
<body>

    <div class="abstract-bg">
        <div class="shape pink"></div>
        <div class="shape purple"></div>
        <div class="shape blue"></div>
    </div>

    <div class="auth-container">
        <!-- Section Information (Gauche) -->
        <div class="auth-info">
            <div class="auth-info-bg"></div>
            <a href="../index.php" class="logo-link">ClubSphere</a>
            <h2>L'excellence associative en Tunisie.</h2>
            <p>Connectez-vous à la plus grande plateforme d'engagement étudiant. Cultivez vos talents, élargissez votre réseau et façonnez votre avenir.</p>
            
            <ul class="auth-features">
                <li>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.95 11.95 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Plateforme sécurisée et 100% nationale
                </li>
                <li>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Boostez votre potentiel universitaire
                </li>
                <li>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Intégrez un réseau dynamique et ambitieux
                </li>
            </ul>
        </div>

        <!-- Section Formulaire (Droite) -->
        <div class="auth-form-wrapper">
            <a href="../index.php" class="btn-retour">⬅ Retour</a>
            <h3>Créer un compte</h3>
            <p>C'est rapide, gratuit et 100% étudiant.</p>

            <?php if($message) echo $message; ?>

            <form action="inscrire.php" method="POST">
                <div class="input-row">
                    <div class="input-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" placeholder="Ton prénom" required>
                    </div>
                    <div class="input-group">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" placeholder="Ton nom" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email" placeholder="prenom.nom@etudiant.fr" required>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label for="dob">Date de Naissance</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                    <div class="input-group">
                        <label for="phone">Numéro de Téléphone</label>
                        <input type="tel" id="phone" name="phone" placeholder="XX XXX XXX" pattern="[0-9]{8}" title="Numéro de téléphone tunisien valide (8 chiffres)" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="Crée un mot de passe solide" required>
                </div>

                <button type="submit" class="btn-submit">M'inscrire gratuitement</button>

                <div class="login-link">
                    Tu as déjà un compte ? <a href="login.php">Connecte-toi ici</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>