<?php
// ============================================================
// FILE: test_db.php
// PURPOSE: Test de la connexion à la base de données
// ============================================================

// Inclusion du fichier de configuration de la base de données
include "config.php";

// Exécution d'une requête SELECT pour récupérer toutes les filières
$result = $conn->query("SELECT * FROM filieres");

// Vérification si des résultats ont été trouvés (> 0 filières)
if ($result->num_rows > 0) {
    // Affichage du titre "Filières trouvées :"
    echo "<h2>Filières trouvées :</h2>";
    
    // Boucle pour afficher chaque filière
    while ($row = $result->fetch_assoc()) {
        // Affichage du nom de la filière suivi d'une ligne vide
        echo $row['nom'] . "<br>";
    }
} else {
    // Message si aucune filière n'a été trouvée
    echo "Aucune filière trouvée ou table vide.";
}

// Fermeture de la connexion à la base de données
$conn->close();
?>