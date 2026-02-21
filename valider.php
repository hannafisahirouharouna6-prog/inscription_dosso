<?php
// ============================================================
// FILE: valider.php
// PURPOSE: Valider l'inscription d'un étudiant (SÉCURISÉ)
// ============================================================

// Inclusion du fichier de configuration de la base de données
include "config.php";

// Vérification que l'ID est bien fourni dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Arrêt du script si l'ID est manquant
    die("ID d'étudiant manquant");
}

// Récupération de l'ID de l'étudiant depuis l'URL et conversion en entier
$id = intval($_GET['id']); // Conversion en entier pour éviter les injections SQL

// Préparation de la requête SQL sécurisée (prepared statement)
$stmt = $conn->prepare("UPDATE etudiants SET statut = 'Validé' WHERE id = ?");

// Liaison du paramètre à la requête (i = integer)
$stmt->bind_param("i", $id);

// Exécution de la requête UPDATE
$stmt->execute();

// Fermeture du statement
$stmt->close();

// Redirection vers le tableau de bord admin
header("Location: admin.php");
exit;
?>