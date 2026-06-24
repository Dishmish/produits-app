<?php
require_once '../app/db.php';

$stmt = $pdo->query("SELECT * FROM produits ORDER BY created_at DESC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des produits</title>
</head>
<body>
    <h1>Produits</h1>

    <form action="ajouter.php" method="POST">
        <input type="text" name="nom" placeholder="Nom du produit" required>
        <input type="number" step="0.01" name="prix" placeholder="Prix" required>
        <button type="submit">Ajouter</button>
    </form>

    <ul>
        <?php foreach ($produits as $p): ?>
            <li>
                <?= htmlspecialchars($p['nom']) ?> — <?= $p['prix'] ?> $
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
