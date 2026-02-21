<?php
// ============================================================
// FILE: imprimer.php
// PURPOSE: Affichage d'une fiche d'inscription imprimable
// ============================================================

// Inclusion du fichier de configuration de la base de données
include "config.php";

// Récupération du matricule depuis l'URL (?matricule=XXXXX)
$matricule = $_GET['matricule'];

// Préparation de la requête SELECT sécurisée pour récupérer l'étudiant
$stmt = $conn->prepare("SELECT * FROM etudiants WHERE matricule = ?");

// Liaison du paramètre string au matricule
$stmt->bind_param("s", $matricule);

// Exécution de la requête
$stmt->execute();

// Récupération des données de l'étudiant sous forme de tableau associatif
$e = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Déclaration du type de document et langue française -->
    <meta charset="UTF-8">
    <!-- Titre de la page affichant le matricule de l'étudiant -->
    <title>Fiche d'inscription - <?= htmlspecialchars($matricule) ?></title>
    <!-- Lien vers la feuille de styles CSS -->
    <link rel="stylesheet" href="style.css">
    <!-- Styles CSS personnalisés pour cette page (optimisé pour l'impression) -->
    <style>
        /* Fond blanc et texte noir pour l'impression */
        body { background: white; color: black; }
        /* Conteneur blanc sans ombre pour l'impression */
        .container { background: white; box-shadow: none; width: 700px; }
        /* Titre en couleur vert foncé */
        h2 { color: #3d4e17; }
        /* Paragraphes avec police 18px et espacement */
        p { font-size: 18px; margin: 10px 0; }
    </style>
</head>
<body>
    <!-- Affichage de la photo de l'étudiant si elle existe -->
    <?php if (!empty($e['photo'])): ?>
        <!-- Image de la photo de profil (100px de largeur) -->
        <img src="<?= htmlspecialchars($e['photo']) ?>" width="100" alt="Photo étudiant">
    <?php endif; ?>
	<!-- Conteneur principal de la fiche d'inscription -->
	<div class="container">
        <!-- Titre principal de la fiche -->
        <h2>FICHE D'INSCRIPTION - UNIVERSITÉ DE DOSSO</h2>
        <!-- Affichage du matricule de l'étudiant -->
        <p><strong>Matricule :</strong> <?= htmlspecialchars($e['matricule']) ?></p>
        <!-- Affichage du nom de l'étudiant -->
        <p><strong>Nom :</strong> <?= htmlspecialchars($e['nom']) ?></p>
        <!-- Affichage du prénom de l'étudiant -->
        <p><strong>Prénom :</strong> <?= htmlspecialchars($e['prenom']) ?></p>
        <!-- Affichage de la date de naissance -->
        <p><strong>Date de naissance :</strong> <?= htmlspecialchars($e['date_naissance']) ?></p>
        <!-- Affichage du sexe/genre de l'étudiant -->
        <p><strong>Sexe :</strong> <?= htmlspecialchars($e['sexe']) ?></p>
        <!-- Affichage du numéro de téléphone -->
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($e['telephone']) ?></p>
        <!-- Affichage de l'adresse email -->
        <p><strong>Email :</strong> <?= htmlspecialchars($e['email']) ?></p>
        <!-- Affichage de la faculté d'inscription -->
        <p><strong>Faculté :</strong> <?= htmlspecialchars($e['faculte']) ?></p>
        <!-- Affichage de la filière d'études -->
        <p><strong>Filière :</strong> <?= htmlspecialchars($e['filiere']) ?></p>
        <!-- Affichage du niveau d'études (L1, L2, L3, M1, M2) -->
        <p><strong>Niveau :</strong> <?= htmlspecialchars($e['niveau']) ?></p>
        <!-- Affichage de la date d'inscription -->
        <p><strong>Date d'inscription :</strong> <?= htmlspecialchars($e['date_inscription']) ?></p>
        <!-- Affichage du statut de l'inscription (En attente / Validé) -->
        <p><strong>Statut :</strong> <?= htmlspecialchars($e['statut']) ?></p>
        <!-- Espacement avant le bouton -->
        <br>
        <!-- Bouton pour imprimer la fiche (utilise la fonction print() du navigateur) -->
        <button onclick="window.print()" class="btn-primary">Imprimer cette fiche</button>
    </div>
</body>
</html>
        <!-- Affichage du nom de l'étudiant -->
        <p><strong>Nom :</strong> <?= htmlspecialchars($e['nom']) ?></p>
        <!-- Affichage du prénom de l'étudiant -->
        <p><strong>Prénom :</strong> <?= htmlspecialchars($e['prenom']) ?></p>
        <!-- Affichage de la date de naissance -->
        <p><strong>Date de naissance :</strong> <?= htmlspecialchars($e['date_naissance']) ?></p>
        <!-- Affichage du sexe/genre de l'étudiant -->
        <p><strong>Sexe :</strong> <?= htmlspecialchars($e['sexe']) ?></p>
        <!-- Affichage du numéro de téléphone -->
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($e['telephone']) ?></p>
        <!-- Affichage de l'adresse email -->
        <p><strong>Email :</strong> <?= htmlspecialchars($e['email']) ?></p>
        <!-- Affichage de la faculté d'inscription -->
        <p><strong>Faculté :</strong> <?= htmlspecialchars($e['faculte']) ?></p>
        <!-- Affichage de la filière d'études -->
        <p><strong>Filière :</strong> <?= htmlspecialchars($e['filiere']) ?></p>
        <!-- Affichage du niveau d'études (L1, L2, L3, M1, M2) -->
        <p><strong>Niveau :</strong> <?= htmlspecialchars($e['niveau']) ?></p>
        <!-- Affichage de la date d'inscription -->
        <p><strong>Date d'inscription :</strong> <?= htmlspecialchars($e['date_inscription']) ?></p>
        <!-- Affichage du statut de l'inscription (En attente / Validé) -->
        <p><strong>Statut :</strong> <?= htmlspecialchars($e['statut']) ?></p>
        <!-- Espacement avant le bouton -->
        <br>
        <!-- Bouton pour imprimer la fiche (utilise la fonction print() du navigateur) -->
        <button onclick="window.print()" class="btn-primary">Imprimer cette fiche</button>
    </div>
</body>
</html>