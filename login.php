<?php
// ============================================================
// FILE: login.php
// PURPOSE: Authentification administrateur sécurisée
// ============================================================

// Démarrage de la session pour gérer les variables de session
session_start();

// Inclusion du fichier de configuration de la base de données
include "config.php";

// Initialisation d'une variable pour les messages d'erreur
$error = ""; // Message d'erreur vide au départ

// Vérification si le formulaire a été soumis via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération du nom d'utilisateur du formulaire (ou chaîne vide si absent)
    $username = $_POST['username'] ?? '';
    
    // Récupération du mot de passe du formulaire (ou chaîne vide si absent)
    $password = $_POST['password'] ?? '';

    // Préparation de la requête SELECT sécurisée pour chercher l'admin
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    
    // Liaison du paramètre string (s) au nom d'utilisateur
    $stmt->bind_param("s", $username);
    
    // Exécution de la requête préparée
    $stmt->execute();
    
    // Récupération du résultat
    $result = $stmt->get_result();
    
    // Récupération des données de l'admin sous forme de tableau associatif
    $admin = $result->fetch_assoc();

    // Vérification que l'admin existe et que le mot de passe est correct
    // password_verify() compare le mot de passe saisi avec le hash en base de données
    if ($admin && password_verify($password, $admin['password'])) {
        // Définition de la variable de session 'admin' à true (authentification réussie)
        $_SESSION['admin'] = true;
        
        // Redirection vers le tableau de bord admin
        header("Location: admin.php");
        exit;
    } else {
        // Message d'erreur si les identifiants sont incorrects
        $error = "Identifiants incorrects. Vérifiez votre email et mot de passe.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Déclaration du type de document et langue française -->
    <meta charset="UTF-8">
    <!-- Configuration de la fenêtre pour les appareils mobiles (responsive) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Titre de la page affiché dans l'onglet du navigateur -->
    <title>Connexion Admin - UDO</title>
    <!-- Lien vers la feuille de styles CSS globale -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- En-tête du site avec logo et navigation -->
<header>
    <!-- Conteneur du logo -->
    <div class="logo-container">
        <!-- Image logo de l'université -->
        <img src="logo_udo.png" alt="Logo Université de Dosso">
        <!-- Texte du logo -->
        <span class="logo-text">UDO</span>
    </div>
    <!-- Navigation principale -->
    <nav>
        <!-- Lien vers la page d'accueil -->
        <a href="index.html">Accueil</a>
        <!-- Lien vers la page de préinscription -->
        <a href="inscription.html">S'inscrire</a>
        <!-- Lien vers la page de connexion admin -->
        <a href="login.php">Connexion Admin</a>
		<!-- Lien vers la page de création de compte -->
		<a href="register.php">Créer un compte</a>
        <!-- Lien vers la préinscription UDO -->
        <a href="inscription.html">Préinscription UDO</a>
        <!-- Lien retour -->
        <a href="index.html">Retour à l'accueil</a>
    </nav>
</header>

<!-- Contenu principal de la page -->
<main>
    <!-- Conteneur central pour le formulaire -->
    <div class="container">
        <!-- Titre de la page -->
        <h2>Connexion Administration</h2>

        <!-- Affichage du message d'erreur s'il existe -->
        <?php if (!empty($error)): ?>
            <!-- Message d'erreur en rouge -->
            <p style="color: red; text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <!-- Formulaire de connexion admin -->
        <form method="POST">
            <!-- Label pour le champ nom d'utilisateur -->
            <label>Nom d'utilisateur (email)</label>
            <!-- Champ de texte pour le nom d'utilisateur -->
            <input type="text" name="username" placeholder="hannafisahirouharouna6@gmail.com" required>

            <!-- Label pour le champ mot de passe -->
            <label>Mot de passe</label>
            <!-- Champ de mot de passe (texte masqué) -->
            <input type="password" name="password" required>

            <!-- Bouton de soumission du formulaire -->
            <button type="submit" class="btn-primary">Se connecter</button>
        </form>
    </div>
</main>

</body>
</html>