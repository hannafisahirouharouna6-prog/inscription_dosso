<?php
// ============================================================
// FILE: inscription_traitement.php
// PURPOSE: Traiter l'envoi du formulaire d'inscription
// ============================================================

session_start();
include "config.php";

// ============================================================
// ÉTAPE 1: Validation de la requête POST
// ============================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: inscription_index.php");
    exit;
}

// ============================================================
// ÉTAPE 2: Récupérer et valider les données
// ============================================================

$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
$date_naissance = isset($_POST['date_naissance']) ? $_POST['date_naissance'] : '';
$sexe = isset($_POST['sexe']) ? $_POST['sexe'] : '';
$telephone = isset($_POST['telephone']) ? trim($_POST['telephone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$filiere = isset($_POST['filiere']) ? trim($_POST['filiere']) : '';
$niveau = isset($_POST['niveau']) ? $_POST['niveau'] : '';
$anti_spam = isset($_POST['anti_spam']) ? trim($_POST['anti_spam']) : '';

// ============================================================
// ÉTAPE 3: Vérifier la réponse anti-robot
// ============================================================

if ($anti_spam !== '8') {
    die("❌ Réponse au test anti-robot incorrecte. <a href='inscription_index.php'>Retour</a>");
}

// ============================================================
// ÉTAPE 4: Vérifier les champs obligatoires
// ============================================================

if (empty($nom) || empty($prenom) || empty($date_naissance) || empty($sexe) || 
    empty($telephone) || empty($email) || empty($filiere) || empty($niveau)) {
    die("❌ Tous les champs sont obligatoires. <a href='inscription_index.php'>Retour</a>");
}

// ============================================================
// ÉTAPE 5: Valider les fichiers
// ============================================================

$uploads_dir = 'uploads/';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0755, true);
}

// Vérifier le document
if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
    die("❌ Erreur lors du téléchargement du document. <a href='inscription_index.php'>Retour</a>");
}

if ($_FILES['document']['type'] !== 'application/pdf' || $_FILES['document']['size'] > 2000000) {
    die("❌ Le document doit être un PDF de moins de 2 Mo. <a href='inscription_index.php'>Retour</a>");
}

// Vérifier la photo
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    die("❌ Erreur lors du téléchargement de la photo. <a href='inscription_index.php'>Retour</a>");
}

if ($_FILES['photo']['size'] > 2000000) {
    die("❌ La photo doit être moins de 2 Mo. <a href='inscription_index.php'>Retour</a>");
}

// ============================================================
// ÉTAPE 6: Créer les noms de fichiers uniques
// ============================================================

$matricule = 'MAT' . date('YmdHis') . rand(1000, 9999);
$document_name = $matricule . '.pdf';
$photo_name = $matricule . '_photo.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

// ============================================================
// ÉTAPE 7: Déplacer les fichiers téléchargés
// ============================================================

if (!move_uploaded_file($_FILES['document']['tmp_name'], $uploads_dir . $document_name)) {
    die("❌ Erreur lors du déplacement du document. <a href='inscription_index.php'>Retour</a>");
}

if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploads_dir . $photo_name)) {
    unlink($uploads_dir . $document_name);
    die("❌ Erreur lors du déplacement de la photo. <a href='inscription_index.php'>Retour</a>");
}

// ============================================================
// ÉTAPE 8: Insérer dans la base de données
// ============================================================

$query = "INSERT INTO etudiants (nom, prenom, date_naissance, sexe, telephone, email, filiere, niveau, matricule, document, photo, statut, date_inscription) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'En attente', NOW())";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("❌ Erreur de préparation de la requête: " . htmlspecialchars($conn->error));
}

$stmt->bind_param(
    "sssssssss",
    $nom, $prenom, $date_naissance, $sexe, $telephone, $email, $filiere, $niveau, $matricule
);

// Ajouter les fichiers après
$stmt->bind_param("sssssssss", $nom, $prenom, $date_naissance, $sexe, $telephone, $email, $filiere, $niveau, $matricule);

// Réexécuter avec tous les paramètres
$query = "INSERT INTO etudiants (nom, prenom, date_naissance, sexe, telephone, email, filiere, niveau, matricule, document, photo, statut, date_inscription) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'En attente', NOW())";

$stmt = $conn->prepare($query);
$stmt->bind_param("ssssssssss", $nom, $prenom, $date_naissance, $sexe, $telephone, $email, $filiere, $niveau, $matricule, $document_name, $photo_name);

if ($stmt->execute()) {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Inscription Réussie</title>
        <style>
            body {
                background: linear-gradient(to bottom, #0f2b0f, #1e3a0a);
                color: white;
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .success-box {
                background: rgba(144, 238, 144, 0.2);
                border: 3px solid #90EE90;
                padding: 40px;
                border-radius: 15px;
                text-align: center;
                max-width: 500px;
            }
            h1 {
                color: #90EE90;
                margin: 0;
            }
            p {
                color: #ccc;
                line-height: 1.8;
            }
            .matricule {
                background: rgba(0,0,0,0.3);
                padding: 10px;
                border-radius: 5px;
                font-size: 18px;
                font-weight: bold;
                color: #d67c00;
                margin: 20px 0;
            }
            a {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 30px;
                background: #d67c00;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
            }
            a:hover {
                background: #b86a00;
            }
        </style>
    </head>
    <body>
        <div class="success-box">
            <h1>✓ Inscription réussie!</h1>
            <p>Votre dossier a été envoyé avec succès à l'université.</p>
            <div class="matricule">Matricule: <?php echo htmlspecialchars($matricule); ?></div>
            <p>Veuillez conserver ce numéro de matricule pour le suivi de votre dossier.</p>
            <p>L'administration validera votre inscription dans les plus brefs délais.</p>
            <a href="index.html">Retour à l'accueil</a>
        </div>
    </body>
    </html>
    <?php
} else {
    // Supprimer les fichiers en cas d'erreur
    unlink($uploads_dir . $document_name);
    unlink($uploads_dir . $photo_name);
    die("❌ Erreur lors de l'enregistrement: " . htmlspecialchars($conn->error) . " <a href='inscription_index.php'>Retour</a>");
}

$stmt->close();
$conn->close();
?>
