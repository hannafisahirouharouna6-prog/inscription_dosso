<?php
// verifier_filieres.php
// Affiche les filières présentes dans la table `filieres` (sans facultés)

include "config.php";

function tableExists($conn, $name) {
    $res = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($name) . "'");
    return $res && $res->num_rows > 0;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification Filières</title>
    <style>
        body { background: linear-gradient(to bottom, #0f2b0f, #1e3a0a); color: white; font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: rgba(30, 58, 10, 0.9); padding: 30px; border-radius: 15px; }
        h1 { color: #d67c00; text-align: center; border-bottom: 2px solid #d67c00; padding-bottom: 15px; }
        .section { margin: 20px 0; padding: 15px; background: rgba(255,255,255,0.1); border-radius: 10px; }
        .success { background: rgba(144, 238, 144, 0.2); border: 2px solid #90EE90; color: #90EE90; }
        .error { background: rgba(255, 100, 100, 0.2); border: 2px solid #FF6464; color: #FF6464; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #555; }
        th { background: #1e3a0a; color: #d67c00; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h1>✓ Vérification de la Base de Données (Filières)</h1>

    <div class="section">
        <h2>🎓 Filières</h2>
        <?php
        if (!tableExists($conn, 'filieres')) {
            echo "<div class='error'><strong>✗ Table 'filieres' introuvable.</strong> Exécutez <a href='setup_schema_and_data.php'>setup_schema_and_data.php</a> pour créer la table.</div>";
        } else {
            $result = $conn->query("SELECT id, nom FROM filieres ORDER BY nom");
            if ($result && $result->num_rows > 0) {
                echo "<div class='success'><strong>✓ " . $result->num_rows . " filière(s) trouvée(s)</strong></div>";
                echo "<table>";
                echo "<tr><th>ID</th><th>Nom</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='error'><strong>✗ Aucune filière trouvée</strong></div>";
            }
        }
        ?>
    </div>

    <div class="section">
        <h2>🧪 Tests</h2>
        <p>Cliquez sur le bouton ci-dessous pour accéder au formulaire d'inscription :</p>
        <a href="inscription.php" style="display:inline-block;padding:10px 20px;background:#d67c00;color:white;border-radius:6px;text-decoration:none;font-weight:bold;">Aller au formulaire d'inscription →</a>
    </div>

</div>

<?php $conn->close(); ?>

</body>
</html>
