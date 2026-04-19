<?php
session_start();
require '../Config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../Auth/login.php");
    exit();
}
if(!isset($_GET['id'])){
    header("Location: listeclubs.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM clubs WHERE id=?");
$stmt->execute([$id]);
$club = $stmt->fetch();

if(!$club){
    header("Location: listeclubs.php");
    exit();
}

$users = $pdo->query("SELECT id, nom FROM users WHERE role='admin' OR role='etudiant'")->fetchAll();

if(isset($_POST['update'])){
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $resp = $_POST['responsable_id'];

    $stmt = $pdo->prepare("
        UPDATE clubs 
        SET nom=?, description=?, responsable_id=?
        WHERE id=?
    ");

    $stmt->execute([$nom, $desc, $resp, $id]);

    header("Location: listeclubs.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Club - ClubSphere Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-accent: #6C63FF;
            --secondary-accent: #FF6584;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.6);
            --text-dark: #2A2D34;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fafafe;
            min-height: 100vh;
            background-image: radial-gradient(circle at top right, rgba(108, 99, 255, 0.1), transparent),
                              radial-gradient(circle at bottom left, rgba(255, 101, 132, 0.1), transparent);
            display: flex;
            flex-direction: column;
        }

        .navbar-admin {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            padding: 15px 40px;
        }

        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .form-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 600px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-accent);
            margin-bottom: 10px;
        }

        .form-control, .form-select {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #eee;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.1);
        }

        .btn-update {
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            color: white;
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 10px 20px rgba(108, 99, 255, 0.2);
            transition: all 0.3s;
        }

        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(108, 99, 255, 0.3);
            color: white;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-accent), var(--secondary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-admin">
    <div class="container-fluid">
        <a href="Acceuil_Admin.php" class="logo"><i class="fa-solid fa-shapes"></i> ClubSphere Admin</a>
        <a href="listeclubs.php" class="btn btn-outline-secondary btn-sm rounded-pill">Reatour à la liste des clubs</a>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <h2 class="fw-bold text-center mb-4">Modifier le Club</h2>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nom du Club</label>
                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($club['nom']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($club['description']) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Responsable du Club</label>
                <select name="responsable_id" class="form-select" required>
                    <?php foreach($users as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= $u['id'] == $club['responsable_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['nom']) ?> (<?= htmlspecialchars($u['id']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="update" class="btn-update">
                <i class="fa-solid fa-save me-2"></i> Enregistrer les modifications
            </button>
        </form>
    </div>
</div>

</body>
</html>