<!DOCTYPE html>
<!-- Document HTML5 avec langue française -->
<html lang="fr">
<head>
    <!-- Déclaration du type de document et jeu de caractères UTF-8 -->
    <meta charset="UTF-8">
    <!-- Configuration pour la responsivité sur mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Titre de la page affiché dans l'onglet du navigateur -->
    <title>Inscription - Université de Dosso</title>
    <!-- Lien vers la feuille de styles CSS globale -->
    <link rel="stylesheet" href="style.css">
    <!-- Styles CSS personnalisés pour cette page d'inscription -->
    <style>
        /* Fond de page avec dégradé vert (couleurs UDO) */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #0f2b0f, #1e3a0a);
            color: white;
        }
        
        /* En-tête de la page avec navigation */
        header {
            background: #1e3a0a;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Conteneur du logo avec image et texte */
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        /* Image du logo */
        .logo-container img {
            height: 60px;
            margin-right: 15px;
        }
        
        /* Texte du logo en couleur orange (signature UDO) */
        .logo-text {
            font-size: 30px;
            color: #d67c00;
        }
        
        /* Liens de navigation */
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 30px;
            font-weight: bold;
        }
        
        /* Conteneur du formulaire */
        .container {
            max-width: 600px;
            margin: 80px auto;
            background: rgba(30, 58, 10, 0.8);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }
        
        /* Titre du formulaire */
        h2 {
            color: #d67c00;
            text-align: center;
            margin-bottom: 30px;
        }
        
        /* Étiquettes des champs du formulaire */
        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
            color: #ccc;
        }
        
        /* Champs de saisie (input) et listes déroulantes (select) */
        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        /* Options du select */
        select option {
            background: #1e3a0a;
            color: white;
        }
        
        /* Texte de placeholder des champs */
        input::placeholder {
            color: #aaa;
        }
        
        /* Bouton de soumission */
        button {
            width: 100%;
            padding: 15px;
            background: #d67c00;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        
        /* Effet de survol du bouton */
        button:hover {
            background: #b86a00;
        }
        
        /* Message d'avertissement */
        .warning {
            background: rgba(255, 100, 100, 0.2);
            border: 2px solid #FF6B6B;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #FFD700;
            text-align: center;
        }
        
        /* Message de succès */
        .success {
            background: rgba(144, 238, 144, 0.2);
            border: 2px solid #90EE90;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #90EE90;
            text-align: center;
        }
    </style>
</head>
<body>

<!-- En-tête du site -->
<header>
    <!-- Logo et texte -->
    <div class="logo-container">
        <!-- Image logo -->
        <img src="logo_udo.png" alt="Logo UDO">
        <!-- Texte du logo -->
        <span class="logo-text">UDO</span>
    </div>
    
    <!-- Navigation principale -->
    <nav>
        <!-- Lien vers l'accueil -->
        <a href="index.html">Accueil</a>
        <!-- Lien vers la page à propos -->
        <a href="apropos.html">À propos</a>
        <!-- Lien vers les formations -->
        <a href="formations.html">Formations</a>
        <!-- Lien vers les filières -->
        <a href="filiere.html">Filières</a>
        <!-- Lien vers le contact -->
        <a href="contact.html">Contact</a>
        <!-- Lien vers la connexion -->
        <a href="login.php">Connexion</a>
    </nav>
</header>

<!-- Conteneur du formulaire d'inscription -->
<div class="container">
    <!-- Titre du formulaire -->
    <h2>📝 Inscription Étudiant</h2>

    <?php
    // ============================================================
    // Récupération des filières pour le formulaire
    // ============================================================
    
    // Inclusion du fichier de configuration de la base de données
    include "config.php";
    
    // Initialisation du tableau des filières
    $filieres_list = [];
    $error_message = "";
    
    // Requête SQL pour récupérer toutes les filières
    $query = "SELECT id, nom FROM filieres ORDER BY nom";
    $result = $conn->query($query);
    
    // Gestion des erreurs
    if (!$result) {
        $error_message = "Erreur SQL: " . $conn->error;
    } elseif ($result->num_rows === 0) {
        $error_message = "Aucune filière trouvée. Veuillez vérifier la base de données.";
    } else {
        // Récupération des filières
        while ($row = $result->fetch_assoc()) {
            $filieres_list[] = $row;
        }
    }
    ?>

    <!-- Affichage des messages d'erreur -->
    <?php if (!empty($error_message)): ?>
        <div class="warning">
            <strong>⚠️ Attention !</strong><br>
            <?php echo $error_message; ?><br>
            <small>Contactez l'administration pour plus d'informations.</small>
        </div>
    <?php else: ?>
        <div class="success">
            ✓ <?php echo count($filieres_list); ?> filière(s) disponible(s)
        </div>
    <?php endif; ?>

    <!-- Formulaire d'inscription (méthode POST, multi-fichiers) -->
    <form action="inscription_traitement.php" method="POST" enctype="multipart/form-data">
        <!-- Champ Nom -->
        <label>Nom</label>
        <input type="text" name="nom" required>

        <!-- Champ Prénom -->
        <label>Prénom</label>
        <input type="text" name="prenom" required>

        <!-- Champ Date de naissance -->
        <label>Date de naissance</label>
        <input type="date" name="date_naissance" required>

        <!-- Liste déroulante Sexe -->
        <label>Sexe</label>
        <select name="sexe" required>
            <!-- Option vide par défaut -->
            <option value="">Sélectionner</option>
            <!-- Option Masculin -->
            <option value="Masculin">Masculin</option>
            <!-- Option Féminin -->
            <option value="Féminin">Féminin</option>
        </select>

        <!-- Champ Téléphone -->
        <label>Téléphone</label>
        <input type="tel" name="telephone" required>

        <!-- Champ Email -->
        <label>Email</label>
        <input type="email" name="email" required>

        <!-- Liste déroulante Filière (chargée dynamiquement) -->
        <label>Filière</label>
        <select name="filiere" required>
            <!-- Option vide par défaut -->
            <option value="">
                <?php 
                if (empty($error_message)) {
                    echo "Sélectionner une filière (" . count($filieres_list) . ")";
                } else {
                    echo "Erreur: Filières non disponibles";
                }
                ?>
            </option>
            
            <!-- Affichage des filières -->
            <?php foreach ($filieres_list as $filiere): ?>
                <option value="<?php echo htmlspecialchars($filiere['nom']); ?>">
                    <?php echo htmlspecialchars($filiere['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Liste déroulante Niveau d'étude -->
        <label>Niveau</label>
        <select name="niveau" required>
            <!-- Licence 1ère année -->
            <option value="L1">L1 - Licence 1ère année</option>
            <!-- Licence 2ème année -->
            <option value="L2">L2 - Licence 2ème année</option>
            <!-- Licence 3ème année -->
            <option value="L3">L3 - Licence 3ème année</option>
            <!-- Master 1ère année -->
            <option value="M1">M1 - Master 1ère année</option>
            <!-- Master 2ème année -->
            <option value="M2">M2 - Master 2ème année</option>
        </select>

        <!-- Champ pour l'upload du document PDF -->
        <label>Document (PDF - max 2 Mo)</label>
        <input type="file" name="document" accept="application/pdf" required>

        <!-- Champ pour l'upload de la photo -->
        <label>Photo (JPG/PNG - max 2 Mo)</label>
        <input type="file" name="photo" accept="image/*" required>

        <!-- Champ anti-spam simple (question mathématique) -->
        <label>Combien font 5 + 3 ? (anti-robot)</label>
        <input type="text" name="anti_spam" required>

        <!-- Bouton de soumission du formulaire -->
        <button type="submit" <?php echo !empty($error_message) ? 'disabled style="background: #666; cursor: not-allowed;"' : ''; ?>>
            Valider mon inscription
        </button>
    </form>

    <?php
    // Fermeture de la connexion à la base de données
    $conn->close();
    ?>
</div>

</body>
</html>
