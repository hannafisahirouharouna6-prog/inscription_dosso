<?php
// init_filieres_clean.php
// Exécute l'Option A : recrée proprement la table filieres et insère les 8 filières
require_once 'config.php';

if (!isset($conn) || !$conn) {
    die('Connexion à la base de données non disponible.');
}

$messages = [];
$errors = [];

try {
    // 1. Désactiver temporairement les contraintes FK
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");
    $messages[] = "✓ Contraintes FK désactivées temporairement.";

    // 2. Supprimer la table si elle existe
    if ($conn->query("DROP TABLE IF EXISTS filieres")) {
        $messages[] = "✓ Ancienne table filieres supprimée (si existante).";
    } else {
        $errors[] = "⚠️ Erreur lors de la suppression: " . $conn->error;
    }

    // 3. Créer la table proprement (schéma filières-only)
    $createSQL = "CREATE TABLE filieres (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($createSQL)) {
        $messages[] = "✓ Table filieres créée (schéma filières-only: id, nom).";
    } else {
        $errors[] = "❌ Erreur création table: " . $conn->error;
        throw new Exception($conn->error);
    }

    // 4. Insérer les 8 filières
    $filieres = [
        'Informatique de Gestion',
        'Réseau et Télécommunication',
        'Cybersécurité, Cybercriminalité et Protection des Données',
        'Métier Multimédia et Internet',
        'Marketing Numérique',
        'Système Numérique',
        'Environnement Numérique Données',
        'Génie Civil'
    ];

    $stmt = $conn->prepare("INSERT INTO filieres (nom) VALUES (?)");
    if (!$stmt) {
        throw new Exception("Erreur préparation: " . $conn->error);
    }

    $stmt->bind_param("s", $nom);
    $inserted = 0;
    foreach ($filieres as $f) {
        $nom = $f;
        if ($stmt->execute()) {
            $inserted++;
        } else {
            $errors[] = "⚠️ Erreur insertion '{$nom}': " . $stmt->error;
        }
    }
    $stmt->close();

    if ($inserted == count($filieres)) {
        $messages[] = "✓ Toutes les {$inserted} filières insérées avec succès.";
    } else {
        $errors[] = "⚠️ Seulement {$inserted}/" . count($filieres) . " filières insérées.";
    }

    // 5. Réactiver les contraintes FK
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    $messages[] = "✓ Contraintes FK réactivées.";

    // 6. Vérifier le résultat
    $result = $conn->query("SELECT COUNT(*) as total FROM filieres");
    if ($result) {
        $row = $result->fetch_assoc();
        $messages[] = "✓ Vérification: {$row['total']} filière(s) en base.";
    }

} catch (Exception $e) {
    $errors[] = "❌ Exception: " . htmlspecialchars($e->getMessage());
}

// Affichage du résultat
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initialisation des Filières</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #0f2b0f, #1e3a0a);
            color: white;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            background: rgba(30, 58, 10, 0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
        }
        h1 {
            color: #d67c00;
            text-align: center;
            margin-bottom: 30px;
        }
        .messages, .errors {
            background: rgba(255, 255, 255, 0.08);
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid;
        }
        .messages {
            border-color: #90EE90;
        }
        .messages p {
            margin: 5px 0;
            color: #90EE90;
        }
        .errors {
            border-color: #FF6B6B;
        }
        .errors p {
            margin: 5px 0;
            color: #FF6B6B;
        }
        .success {
            background: rgba(144, 238, 144, 0.1);
            border: 2px solid #90EE90;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            color: #90EE90;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #d67c00;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            cursor: pointer;
            border: none;
            width: 100%;
            box-sizing: border-box;
        }
        .btn:hover {
            background: #b86a00;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🎓 Initialisation des Filières</h1>

    <?php if (empty($errors)): ?>
        <div class="success">
            ✓ Succès ! La base de données est maintenant correctement configurée.
        </div>
    <?php endif; ?>

    <?php if (!empty($messages)): ?>
        <div class="messages">
            <strong>✓ Opérations réussies:</strong>
            <?php foreach ($messages as $msg): ?>
                <p><?php echo htmlspecialchars($msg); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <strong>⚠️ Problèmes rencontrés:</strong>
            <?php foreach ($errors as $err): ?>
                <p><?php echo htmlspecialchars($err); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="margin-top: 30px; padding: 15px; background: rgba(255, 255, 255, 0.05); border-radius: 8px;">
        <p style="margin: 0; color: #ccc;"><strong>Prochaines étapes:</strong></p>
        <ol style="color: #ccc;margin-top: 10px;">
            <li>Vérifiez les filières: <a href="diagnostic_filieres.php" style="color: #d67c00;">diagnostic_filieres.php</a></li>
            <li>Testez le formulaire: <a href="inscription.html" style="color: #d67c00;">inscription.html</a></li>
        </ol>
    </div>

    <a href="inscription.html" class="btn">📝 Aller au formulaire d'inscription</a>
</div>

</body>
</html>
