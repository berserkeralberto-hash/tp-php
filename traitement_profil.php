<?php
session_start();

require_once 'config/connexion.php';

if (empty($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');

if (empty($nom) || empty($prenom)) {
    header('Location: profil.php');
    exit;
}

$stmt = $pdo->prepare("
    UPDATE utilisateurs
    SET nom = :nom,
        prenom = :prenom
    WHERE id = :id
");

$stmt->execute([
    ':nom' => htmlspecialchars($nom),
    ':prenom' => htmlspecialchars($prenom),
    ':id' => $_SESSION['utilisateur_id']
]);

$_SESSION['utilisateur_prenom'] = $prenom;

header('Location: accueil.php');
exit;