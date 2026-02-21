<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Déclaration du type de document et langue française -->
    <meta charset="UTF-8">
    <!-- Configuration de la fenêtre pour les appareils mobiles (responsive) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Titre de la page affiché dans l'onglet du navigateur -->
    <title>Création de compte - UDO</title>
    <!-- Lien vers la feuille de styles CSS globale -->
    <link rel="stylesheet" href="style.css">
    <!-- Styles CSS personnalisés pour la page d'enregistrement -->
    <style>
        /* Fond dégradé du bas au haut avec couleurs UDO */
        .register-page { background: linear-gradient(to bottom, #1e3a0a, #0f2b0f); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        /* Boîte d'enregistrement avec effet de verre (glass morphism) */
        .register-box { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 50px; width: 100%; max-width: 450px; box-shadow: 0 15px 40px rgba(0,0,0,0.5); text-align: center; color: white; }
        
        /* Titre de la boîte en orange (couleur signature UDO) */
        .register-box h2 { color: #d67c00; margin-bottom: 30px; font-size: 32px; }
        
        /* Champs de saisie avec styles cohérents */
        .register-box input { width: 100%; padding: 15px; margin: 15px 0; border: none; border-radius: 8px; background: rgba(255,255,255,0.15); color: white; font-size: 16px; }
        
        /* Texte de placeholder gris clair */
        .register-box input::placeholder { color: #ccc; }
        
        /* Bouton de soumission */
        .register-box button { width: 100%; padding: 15px; background: #d67c00; color: white; border: none; border-radius: 8px; font-size: 18px; cursor: pointer; margin-top: 20px; }
        
        /* Effet de survol du bouton */
        .register-box button:hover { background: #b86a00; }
        
        /* Conteneur des liens de navigation */
        .links { margin-top: 30px; font-size: 16px; }
        
        /* Liens de navigation en couleur orange */
        .links a { color: #d67c00; text-decoration: none; margin: 0 20px; font-weight: bold; }
        
        /* Effet de survol des liens */
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body class="register-page">

    <!-- Boîte principale d'enregistrement -->
    <div class="register-box">
        <!-- Logo UDO avec hauteur 80px -->
        <img src="logo_udo.png" alt="Logo UDO" style="height: 80px; margin-bottom: 20px;">
        
        <!-- Titre principal de la page -->
        <h2>Création de compte</h2>

        <!-- Formulaire d'enregistrement (POST) -->
        <!-- REMARQUE: Le formulaire n'a pas d'action définie - à implémenter côté serveur -->
        <form method="POST" action="register_traitement.php">
            <!-- Champ pour le nom complet -->
            <input type="text" name="nom" placeholder="Nom complet" required>
            
            <!-- Champ pour l'email -->
            <input type="email" name="email" placeholder="Email" required>
            
            <!-- Champ pour le mot de passe -->
            <input type="password" name="password" placeholder="Mot de passe" required>
            
            <!-- Champ pour confirmer le mot de passe -->
            <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required>
            
            <!-- Bouton de soumission du formulaire -->
            <button type="submit">Créer mon compte</button>
        </form>

        <!-- Section des liens de navigation -->
        <div class="links">
            <!-- Lien vers la page de connexion pour les utilisateurs existants -->
            <a href="login.php">Déjà un compte ? Se connecter</a>
            <!-- Lien vers la page de préinscription -->
            <a href="inscription.html">Préinscription UDO</a>
            <!-- Lien retour à la page d'accueil -->
            <a href="index.html">Retour à l'accueil</a>
        </div>
    </div>

</body>
</html>