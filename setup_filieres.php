<?php
// setup_filieres.php
// Installe la table `filieres` (si nécessaire) et insère les filières de base.
require_once 'config.php';

// `config.php` fournit déjà la connexion `$conn`.
if (!isset($conn) || !$conn) {
    die('Connexion à la base de données non disponible (vérifiez config.php).');
}

// Si la colonne `faculte_id` existe dans `filieres`, supprimer sa contrainte FK puis la colonne
$colRes = $conn->query("SHOW COLUMNS FROM filieres LIKE 'faculte_id'");
if ($colRes && $colRes->num_rows > 0) {
    // trouver le nom de la contrainte FK (s'il existe)
    $fkRes = $conn->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'filieres' AND COLUMN_NAME = 'faculte_id' AND REFERENCED_TABLE_NAME IS NOT NULL");
    if ($fkRes && $fkRes->num_rows > 0) {
        $fk = $fkRes->fetch_assoc();
        $fkName = $fk['CONSTRAINT_NAME'];
        if ($fkName) {
            $conn->query("ALTER TABLE filieres DROP FOREIGN KEY `" . $conn->real_escape_string($fkName) . "`");
        }
    }
    // Supprimer la colonne faculte_id
    $conn->query("ALTER TABLE filieres DROP COLUMN faculte_id");
}

// Créer la table filieres si elle n'existe pas (schéma minimal)
$conn->query("CREATE TABLE IF NOT EXISTS filieres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Vider et insérer les filières de base
$conn->query('DELETE FROM filieres');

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

$stmt = $conn->prepare('INSERT INTO filieres (nom) VALUES (?)');
$stmt->bind_param('s', $nom);
foreach ($filieres as $n) {
    $nom = $n;
    $stmt->execute();
}

// Insérer les filières
$stmt->close();

// Redirection vers le diagnostic
header('Location: diagnostic_filieres.php');
exit;
?>
?>
    <div class="stats">
        <div class="stat-item">
            <div class="stat-number" style="color: #90EE90;"><?php echo $success_count; ?></div>
            <div class="stat-label">Créations réussies</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #FF6B6B;"><?php echo $error_count; ?></div>
            <div class="stat-label">Erreurs</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #d67c00;"><?php echo count($messages); ?></div>
            <div class="stat-label">Messages</div>
        </div>
    </div>
    
    <!-- Messages de résultat -->
    <?php if ($success_count > 0 && $error_count == 0): ?>
        <div class="badge-success">
            <strong>✓ Succès !</strong> Toutes les facultés et filières ont été créées avec succès.
        </div>
    <?php elseif ($error_count > 0): ?>
        <div class="badge-error">
            <strong>⚠️ Attention !</strong> <?php echo $error_count; ?> erreur(s) rencontrée(s).
        </div>
    <?php endif; ?>
    
    <!-- Journal des opérations -->
    <div class="messages">
        <h3 style="color: #d67c00; margin-top: 0;">📋 Journal des opérations :</h3>
        <?php foreach ($messages as $msg): ?>
            <div class="message-line">
                <?php echo $msg; ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Résumé -->
    <div style="background: rgba(255, 255, 255, 0.05); padding: 15px; border-radius: 10px; margin-top: 20px;">
        <p style="margin: 0; text-align: center; color: #ccc;">
            <strong style="color: #d67c00;">2 Facultés</strong> créées avec 
            <strong style="color: #d67c00;">8 Filières</strong> disponibles
        </p>
    </div>
    
    <!-- Boutons d'action -->
    <div class="btn-group">
        <a href="index.html" class="btn">🏠 Retour à l'accueil</a>
        <a href="inscription.html" class="btn">📝 Commencer les inscriptions</a>
    </div>
</div>

</body>
</html>
