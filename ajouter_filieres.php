<?php
// ============================================================
// FILE: ajouter_filieres.php
// PURPOSE: Script pour ajouter les filières à la base de données
// NOTE: À exécuter une seule fois (http://localhost/inscription_dosso/ajouter_filieres.php)
// ============================================================

// Inclusion du fichier de configuration de la base de données
include "config.php";

// Tableau contenant toutes les filières à ajouter (version corrigée - sans 'faculte')
// Chaque filière est simplement son nom
$filieres = [
    'Informatique de Gestion',
    'Réseau et Télécommunication',
    'Cybersécurité, Cybercriminalité et Protection des Données',
    'Métier Multimédia et Internet',
    'Marketing Numérique',
    'Système Numérique',
    'Génie Civil',
    'Environnement Numérique Données',
];

// Initialisation des compteurs
$ajoutees = 0; // Nombre de filières ajoutées avec succès
$erreurs = 0;  // Nombre de filières qui n'ont pas pu être ajoutées
$errors_messages = []; // Tableau pour stocker les messages d'erreur
$supprimees = 0; // Nombre de filières supprimées

// ÉTAPE 1: SUPPRIMER TOUTES LES FILIÈRES EXISTANTES
// ============================================================
$delete_result = $conn->query("DELETE FROM filieres");

if ($delete_result) {
    // Récupération du nombre de filières supprimées
    $supprimees = $conn->affected_rows;
} else {
    // Erreur lors de la suppression
    $errors_messages[] = "Erreur lors de la suppression des filières existantes: " . $conn->error;
}

// ÉTAPE 2: AJOUTER LES NOUVELLES FILIÈRES
// ============================================================
// Boucle pour ajouter chaque filière
foreach ($filieres as $filiere) {
    // Préparation de la requête INSERT pour ajouter une filière
    // Utilisation uniquement du champ 'nom' (sans 'faculte')
    $stmt = $conn->prepare("INSERT INTO filieres (nom) VALUES (?)");
    
    // Liaison du paramètre (s = string)
    $stmt->bind_param("s", $filiere);
    
    // Exécution de la requête
    if ($stmt->execute()) {
        // Incrémentation du compteur de succès
        $ajoutees++;
    } else {
        // Incrémentation du compteur d'erreurs
        $erreurs++;
        // Stockage du message d'erreur
        $errors_messages[] = "Erreur pour " . $filiere . ": " . $stmt->error;
    }
    
    // Fermeture du statement
    $stmt->close();
}

// Fermeture de la connexion à la base de données
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Déclaration du type de document et langue -->
    <meta charset="UTF-8">
    <!-- Titre de la page -->
    <title>Ajout des Filières - UDO</title>
    <!-- Styles CSS personnalisés -->
    <style>
        /* Fond de la page -->
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #0f2b0f, #1e3a0a);
            color: white;
            padding: 20px;
        }
        
        /* Conteneur principal -->
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: rgba(30, 58, 10, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }
        
        /* Titre -->
        h1 {
            color: #d67c00;
            text-align: center;
            margin-bottom: 30px;
        }
        
        /* Paragraphes -->
        p {
            font-size: 18px;
            line-height: 1.6;
            margin: 15px 0;
        }
        
        /* Classe pour les messages de succès -->
        .success {
            color: #90EE90;
            font-weight: bold;
        }
        
        /* Classe pour les messages d'erreur -->
        .error {
            color: #FF6B6B;
            font-weight: bold;
        }
        
        /* Style pour la liste des filières ajoutées -->
        .filiere-list {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        /* Style pour chaque filière dans la liste -->
        .filiere-item {
            padding: 12px;
            margin: 8px 0;
            background: rgba(214, 124, 0, 0.2);
            border-left: 4px solid #d67c00;
            padding-left: 15px;
            border-radius: 5px;
            font-weight: 500;
        }
        
        /* Bouton de lien -->
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #d67c00;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        /* Effet de survol du bouton -->
        .btn:hover {
            background: #b86a00;
        }
        
        /* Statistiques -->
        .stats {
            display: flex;
            justify-content: space-around;
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #d67c00;
        }
        
        .stat-label {
            font-size: 14px;
            color: #ccc;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<!-- Conteneur principal -->
<div class="container">
    <!-- Titre principal -->
    <h1>📚 Gestion des Filières - Université de Dosso</h1>
    
    <!-- Statistiques -->
    <div class="stats">
        <div class="stat-item">
            <div class="stat-number" style="color: #FF6B6B;"><?php echo $supprimees; ?></div>
            <div class="stat-label">Filières supprimées</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #90EE90;"><?php echo $ajoutees; ?></div>
            <div class="stat-label">Filières ajoutées</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #FF6B6B;"><?php echo $erreurs; ?></div>
            <div class="stat-label">Erreurs</div>
        </div>
    </div>
    
    <!-- Résumé des résultats -->
    <p style="text-align: center; margin-top: 25px;">
        <span class="success">✓ <?php echo $supprimees; ?> filières supprimées</span><br>
        <span class="success">✓ <?php echo $ajoutees; ?> nouvelles filières ajoutées</span>
    </p>
    
    <!-- Message d'erreur s'il y en a -->
    <?php if ($erreurs > 0): ?>
        <p style="text-align: center;">
            <span class="error">✗ <?php echo $erreurs; ?> erreur(s) rencontrée(s)</span>
        </p>
    <?php endif; ?>
    
    <!-- Liste des filières ajoutées -->
    <?php if ($ajoutees > 0): ?>
        <div class="filiere-list">
            <h3 style="color: #d67c00; margin-top: 0; margin-bottom: 15px;">✓ Filières disponibles :</h3>
            <?php $counter = 1; foreach ($filieres as $filiere): ?>
                <div class="filiere-item">
                    <?php echo $counter++; ?>. <?php echo htmlspecialchars($filiere); ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Messages d'erreur détaillés -->
    <?php if (count($errors_messages) > 0): ?>
        <div style="background: rgba(255, 100, 100, 0.2); padding: 15px; border-radius: 10px; margin-top: 20px;">
            <h3 style="color: #FF6B6B;">⚠️ Messages d'erreur :</h3>
            <?php foreach ($errors_messages as $msg): ?>
                <p style="color: #FF6B6B; margin: 8px 0;"><?php echo htmlspecialchars($msg); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Message explicatif de succès -->
    <?php if ($ajoutees == count($filieres) && $erreurs == 0): ?>
        <div style="background: rgba(144, 238, 144, 0.1); padding: 20px; border-radius: 10px; margin-top: 20px; border-left: 4px solid #90EE90;">
            <p style="color: #90EE90; text-align: center; margin: 0;">
                ✓ <strong>Succès !</strong> Toutes les filières ont été importées avec succès.<br>
                Vous pouvez maintenant commencer les inscriptions.
            </p>
        </div>
    <?php endif; ?>
    
    <!-- Boutons de navigation -->
    <div style="text-align: center;">
        <a href="index.html" class="btn">🏠 Retour à l'accueil</a>
        <a href="inscription.html" class="btn" style="margin-left: 10px;">📝 Commencer les inscriptions</a>
    </div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Déclaration du type de document et langue -->
    <meta charset="UTF-8">
    <!-- Titre de la page -->
    <title>Ajout des Filières - UDO</title>
    <!-- Styles CSS personnalisés -->
    <style>
        /* Fond de la page */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #0f2b0f, #1e3a0a);
            color: white;
            padding: 20px;
        }
        
        /* Conteneur principal */
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: rgba(30, 58, 10, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }
        
        /* Titre */
        h1 {
            color: #d67c00;
            text-align: center;
            margin-bottom: 30px;
        }
        
        /* Paragraphes */
        p {
            font-size: 18px;
            line-height: 1.6;
            margin: 15px 0;
        }
        
        /* Classe pour les messages de succès */
        .success {
            color: #90EE90;
            font-weight: bold;
        }
        
        /* Classe pour les messages d'erreur */
        .error {
            color: #FF6B6B;
            font-weight: bold;
        }
        
        /* Style pour la liste des filières ajoutées */
        .filiere-list {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        /* Style pour chaque filière dans la liste */
        .filiere-item {
            padding: 8px;
            margin: 5px 0;
            background: rgba(214, 124, 0, 0.2);
            border-left: 4px solid #d67c00;
            padding-left: 15px;
            border-radius: 5px;
        }
        
        /* Bouton de lien */
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #d67c00;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        /* Effet de survol du bouton */
        .btn:hover {
            background: #b86a00;
        }
    </style>
</head>
<body>

<!-- Conteneur principal -->
<div class="container">
    <!-- Titre principal -->
    <h1>📚 Ajout des Filières à la Base de Données</h1>
    
    <!-- Résumé des résultats -->
    <p>
        <span class="success">✓ Filières ajoutées avec succès : <?php echo $ajoutees; ?></span>
    </p>
    
    <!-- Message d'erreur s'il y en a -->
    <?php if ($erreurs > 0): ?>
        <p>
            <span class="error">✗ Erreurs rencontrées : <?php echo $erreurs; ?></span>
        </p>
    <?php endif; ?>
    
    <!-- Liste des filières ajoutées -->
    <?php if ($ajoutees > 0): ?>
        <div class="filiere-list">
            <h3 style="color: #d67c00; margin-top: 0;">Filières ajoutées :</h3>
            <?php foreach ($filieres as $filiere): ?>
                <div class="filiere-item">
                    <!-- Affichage du nom et de la faculté -->
                    <strong><?php echo htmlspecialchars($filiere['nom']); ?></strong>
                    <br>
                    <small>📍 <?php echo htmlspecialchars($filiere['faculte']); ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Messages d'erreur détaillés -->
    <?php if (count($errors_messages) > 0): ?>
        <div style="background: rgba(255, 100, 100, 0.2); padding: 15px; border-radius: 10px; margin-top: 20px;">
            <h3 style="color: #FF6B6B;">Messages d'erreur :</h3>
            <?php foreach ($errors_messages as $msg): ?>
                <p style="color: #FF6B6B;"><?php echo htmlspecialchars($msg); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Message explicatif -->
    <p style="text-align: center; margin-top: 30px; font-size: 14px; color: #ccc;">
        ✓ Script exécuté avec succès.<br>
        Vous pouvez maintenant <a href="inscription.html" style="color: #d67c00; text-decoration: underline;">commencer les inscriptions</a>.
    </p>
    
    <!-- Bouton retour -->
    <div style="text-align: center;">
        <a href="index.html" class="btn">🏠 Retour à l'accueil</a>
    </div>
</div>

</body>
</html>
