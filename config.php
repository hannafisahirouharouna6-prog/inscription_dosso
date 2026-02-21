<?php
// ============================================================
// FILE: config.php
// PURPOSE: Configuration de la connexion à la base de données
// ============================================================

// Création de la connexion MYSQL à la base de données
$conn = new mysqli("localhost", "root", "", "universite_dosso");

// Vérification si la connexion à la base de données a échoué
if ($conn->connect_error) {
    // Affichage du message d'erreur et arrêt du script
    die("Erreur de connexion : " . $conn->connect_error);
}

// Définir l'encodage UTF-8 pour les caractères spéciaux (accents, etc.)
$conn->set_charset("utf8mb4");
?>