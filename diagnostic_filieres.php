<?php
// diagnostic_filieres.php
// Affiche la liste des filières présentes dans la base (schéma filieres-only).
require_once 'config.php';

// `config.php` fournit la connexion `$conn`.
if (!isset($conn) || !$conn) {
    die('Connexion à la base de données non disponible (vérifiez config.php).');
}

$res = $conn->query('SELECT id, nom FROM filieres ORDER BY nom');
$filieres = [];
if ($res) {
    while ($r = $res->fetch_assoc()) $filieres[] = $r;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Diagnostic - Filières</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;background:#0e2b0e;color:#fff;padding:20px}
        .box{max-width:900px;margin:30px auto;background:rgba(0,0,0,0.35);padding:20px;border-radius:8px}
        h1{color:#d67c00}
        ul{line-height:1.8}
        .empty{color:#ffd700}
        a.btn{display:inline-block;margin-top:15px;padding:10px 14px;background:#d67c00;color:#fff;border-radius:6px;text-decoration:none}
    </style>
</head>
<body>
<div class="box">
    <h1>Diagnostic des Filières</h1>
    <?php if (count($filieres)===0): ?>
        <p class="empty">Aucune filière trouvée. Exécutez <a class="btn" href="setup_filieres.php">setup_filieres.php</a> pour initialiser.</p>
    <?php else: ?>
        <p>Liste des filières (<strong><?php echo count($filieres); ?></strong>):</p>
        <ul>
            <?php foreach ($filieres as $f): ?>
                <li><?php echo htmlspecialchars($f['nom']); ?> (id=<?php echo intval($f['id']); ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
</body>
</html>
