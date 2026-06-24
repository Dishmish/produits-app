<?php
require_once '../app/db.php';

$nom = $_POST['nom'] ?? null;
$prix = $_POST['prix'] ?? null;

if ($nom && $prix) {
    $stmt = $pdo->prepare("INSERT INTO produits (nom, prix) VALUES (?, ?)");
    $stmt->execute([$nom, $prix]);
}

header("Location: index.php");
exit;
