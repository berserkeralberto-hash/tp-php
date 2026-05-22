<?php
session_start();
require_once 'config/connexion.php';

if (empty($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT prenom, nom, email
    FROM utilisateurs
    WHERE id = :id
");

$stmt->execute([
    ':id' => $_SESSION['utilisateur_id']
]);

$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: connexion.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a class="logo" href="#">MonSite</a>

    <div>
        <a href="accueil.php">Accueil</a>
        <a href="deconnexion.php">Déconnexion</a>
    </div>
</nav>

<div class="container">

    <h1>Mon Profil</h1>

    <form action="traitement_profil.php" method="POST">

        <div class="form-group">
            <label>Nom</label>

            <input type="text"
                   name="nom"
                   value="<?= htmlspecialchars($user['nom']) ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Prénom</label>

            <input type="text"
                   name="prenom"
                   value="<?= htmlspecialchars($user['prenom']) ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Email</label>

            <input type="email"
                   value="<?= htmlspecialchars($user['email']) ?>"
                   disabled>
        </div>

        <button type="submit" class="btn">
            Enregistrer
        </button>

    </form>

</div>

</body>
</html>