<?php
// ============================================================
// FILE: espace_etudiant.php
// PURPOSE: Espace personnel de l'étudiant (protection par session)
// ============================================================

// Démarrage de la session pour vérifier l'authentification
session_start();

// Vérification que l'étudiant est connecté (vérification de l'ID en session)
if (!isset($_SESSION['etudiant_id'])) {
    // Redirection vers la page de connexion si non authentifié
    header("Location: login.php");
    exit;
}

// Affichage d'un message de bienvenue avec le nom et prénom de l'étudiant
// htmlspecialchars() pour éviter les failles XSS
echo "<h1>Bienvenue " . htmlspecialchars($_SESSION['nom']) . " " . htmlspecialchars($_SESSION['prenom']) . " !</h1>";

// Affichage du matricule de l'étudiant depuis la session
// htmlspecialchars() pour éviter les failles XSS
echo "<p>Matricule : " . htmlspecialchars($_SESSION['matricule']) . "</p>";

// Lien pour accéder à la page de paiement
echo "<a href='paiement.php'>Faire un paiement</a>";
?>