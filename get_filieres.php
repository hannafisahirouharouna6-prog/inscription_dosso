<?php
// ============================================================
// FILE: get_filieres.php
// PURPOSE: Récupération des filières par faculté (API JSON)
// ============================================================

// Inclusion du fichier de configuration de la base de données
include "config.php";

header('Content-Type: application/json; charset=utf-8');

// Retourner toutes les filières (schéma filieres-only)
$result = $conn->query("SELECT id, nom FROM filieres ORDER BY nom");
$filieres = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $filieres[] = ['id' => (int)$row['id'], 'nom' => $row['nom']];
    }
}

echo json_encode(['success' => true, 'filieres' => $filieres]);
?>