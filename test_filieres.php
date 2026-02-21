<?php
// test_filieres.php — script simple pour vérifier la table filieres
require_once 'config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);

echo "<h1>Test Filières</h1>";

$res = $conn->query('SELECT id, nom FROM filieres');
if ($res && $res->num_rows>0) {
    echo "✓ Filières trouvées: " . $res->num_rows . "<br>";
    while ($r = $res->fetch_assoc()) {
        echo "  - ID: " . intval($r['id']) . ", Nom: " . htmlspecialchars($r['nom']) . "<br>";
    }
} else {
    echo "✗ Aucune filière trouvée. Exécutez setup_filieres.php.<br>";
}

echo "<h2>Structure de la table filieres</h2>";
$cols = $conn->query('SHOW COLUMNS FROM filieres');
if ($cols) {
    while ($c = $cols->fetch_assoc()) {
        echo "  - " . htmlspecialchars($c['Field']) . " (" . htmlspecialchars($c['Type']) . ")<br>";
    }
}

$conn->close();
?>
