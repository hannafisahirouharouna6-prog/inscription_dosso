<?php
// setup_schema_and_data.php
// Supprime les facultés et prépare uniquement la table `filieres` puis insère les filières demandées.

include "config.php";

if (!$conn) {
	die("Erreur de connexion à la base de données: " . htmlspecialchars(mysqli_connect_error()));
}

function tableExists($conn, $name) {
	$res = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($name) . "'");
	return $res && $res->num_rows > 0;
}

$messages = [];

// Si la table filieres existe avec une colonne faculte_id, supprimer la contrainte puis la colonne
if (tableExists($conn, 'filieres')) {
	$colRes = $conn->query("SHOW COLUMNS FROM filieres LIKE 'faculte_id'");
	if ($colRes && $colRes->num_rows > 0) {
		$fkRes = $conn->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE 
			WHERE TABLE_SCHEMA = '" . $conn->real_escape_string($conn->database) . "' 
			AND TABLE_NAME = 'filieres' AND COLUMN_NAME = 'faculte_id' AND REFERENCED_TABLE_NAME IS NOT NULL");
		if ($fkRes && $fkRes->num_rows > 0) {
			$fkRow = $fkRes->fetch_assoc();
			$fkName = $fkRow['CONSTRAINT_NAME'];
			if ($fkName) {
				$conn->query("ALTER TABLE filieres DROP FOREIGN KEY `" . $conn->real_escape_string($fkName) . "`");
				$messages[] = "Contrainte FK '$fkName' supprimée sur 'filieres'.";
			}
		}
		$conn->query("ALTER TABLE filieres DROP COLUMN faculte_id");
		$messages[] = "Colonne 'faculte_id' supprimée de 'filieres'.";
	}
}

// Supprimer la table facultes si elle existe (nous n'en avons plus besoin)
if (tableExists($conn, 'facultes')) {
	if ($conn->query("DROP TABLE IF EXISTS facultes")) {
		$messages[] = "Table 'facultes' supprimée.";
	} else {
		$messages[] = "Erreur suppression table 'facultes': " . htmlspecialchars($conn->error);
	}
}

// Créer la table filieres simple (id, nom)
if (!tableExists($conn, 'filieres')) {
	$sql = "CREATE TABLE IF NOT EXISTS filieres (
		id INT AUTO_INCREMENT PRIMARY KEY,
		nom VARCHAR(255) NOT NULL UNIQUE
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
	if ($conn->query($sql) === TRUE) {
		$messages[] = "Table 'filieres' créée.";
	} else {
		$messages[] = "Erreur création table 'filieres': " . htmlspecialchars($conn->error);
	}
} else {
	$messages[] = "Table 'filieres' existe déjà.";
}

// Insérer les filières si elles n'existent pas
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

foreach ($filieres as $f) {
	$stmt = $conn->prepare("SELECT id FROM filieres WHERE nom = ? LIMIT 1");
	$stmt->bind_param('s', $f);
	$stmt->execute();
	$res = $stmt->get_result();
	if ($res->num_rows === 0) {
		$ins = $conn->prepare("INSERT INTO filieres (nom) VALUES (?)");
		$ins->bind_param('s', $f);
		if ($ins->execute()) {
			$messages[] = "Filière ajoutée: $f";
		} else {
			$messages[] = "Erreur insertion filière '$f': " . htmlspecialchars($conn->error);
		}
		$ins->close();
	} else {
		$messages[] = "Filière déjà présente: $f";
	}
	$stmt->close();
}

// Afficher un rapport simple
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<title>Initialisation base - UDO</title>
	<style>
		body{font-family:Arial,Helvetica,sans-serif;background:#0f2b0f;color:#fff;padding:20px}
		.box{max-width:900px;margin:40px auto;background:rgba(30,58,10,0.95);padding:20px;border-radius:10px}
		h1{color:#d67c00}
		ul{line-height:1.8}
		a{color:#90EE90}
	</style>
</head>
<body>
<div class="box">
	<h1>Initialisation de la base de données (mode sans facultés)</h1>
	<p>Résultat des opérations :</p>
	<ul>
		<?php foreach ($messages as $m) { echo '<li>' . htmlspecialchars($m) . '</li>'; } ?>
	</ul>
	<p>Maintenant, vérifiez les filières : <a href="verifier_filieres.php">Vérifier les filières</a></p>
	<p>Ou retour au formulaire : <a href="inscription.php">Formulaire d'inscription</a></p>
</div>
</body>
</html>
<?php
$conn->close();
?>