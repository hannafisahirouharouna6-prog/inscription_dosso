<?php
// ============================================================
// FILE: admin.php
// PURPOSE: Tableau de bord administration (gestion des étudiants)
// ============================================================

// Démarrage de la session pour vérifier l'authentification de l'admin
session_start();

// Vérification que l'admin est connecté
// Si la variable de session 'admin' n'existe pas, l'utilisateur n'est pas authentifié
if (!isset($_SESSION['admin'])) {
    // Redirection vers la page de connexion
    header("Location: login.php");
    exit;
}

// Inclusion du fichier de configuration de la base de données
include "config.php";

// Récupération de tous les étudiants triés par date d'inscription (du plus récent au plus ancien)
$result = $conn->query("SELECT * FROM etudiants ORDER BY date_inscription DESC");

// ============================================================
// Calcul des statistiques
// ============================================================

// Requête pour obtenir le nombre total d'étudiants inscrits
$total = $conn->query("SELECT COUNT(*) as total FROM etudiants")->fetch_assoc()['total'];

// Requête pour obtenir le nombre d'étudiants en attente de validation
$en_attente = $conn->query("SELECT COUNT(*) as attente FROM etudiants WHERE statut='En attente'")->fetch_assoc()['attente'];

// Requête pour obtenir le nombre d'étudiants validés
$valides = $conn->query("SELECT COUNT(*) as valide FROM etudiants WHERE statut='Validé'")->fetch_assoc()['valide'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Déclaration du type de document et langue française -->
    <meta charset="UTF-8">
    <!-- Configuration de la fenêtre pour les appareils mobiles (responsive) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Titre de la page affichée dans l'onglet du navigateur -->
    <title>Administration - UDO</title>
    <!-- Lien vers la feuille de styles CSS -->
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
        <!-- Lien de déconnexion -->
        <a href="logout.php">Déconnexion</a>
    </nav>
</header>

<!-- Contenu principal de la page -->
<main>
    <!-- Conteneur principal avec largeur maximale de 1400px -->
    <div class="container" style="width: 95%; max-width: 1400px; margin-top: 80px;">
        <!-- Titre principal du tableau de bord -->
        <h2>Tableau de bord Administration</h2>

        <!-- Section des statistiques -->
        <div style="background: #1e3a0a; padding: 20px; border-radius: 10px; margin-bottom: 30px; color: white;">
            <!-- Affichage du nombre total d'étudiants inscrits -->
            <p><strong>Total inscrits :</strong> <?php echo $total; ?></p>
            <!-- Affichage du nombre d'étudiants en attente et validés -->
            <p><strong>En attente :</strong> <?php echo $en_attente; ?> | <strong>Validés :</strong> <?php echo $valides; ?></p>
        </div>

        <!-- Tableau pour afficher les informations des étudiants -->
        <table>
            <!-- En-tête du tableau avec les colonnes -->
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Faculté</th>
                <th>Niveau</th>
                <th>Statut</th>
                <th>Document</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>
            <!-- Boucle pour afficher chaque étudiant -->
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <!-- Affichage du matricule de l'étudiant -->
                <td><?php echo htmlspecialchars($row['matricule']); ?></td>
                <!-- Affichage du nom de l'étudiant -->
                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                <!-- Affichage du prénom de l'étudiant -->
                <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                <!-- Affichage de la faculté de l'étudiant -->
                <td><?php echo htmlspecialchars($row['faculte']); ?></td>
                <!-- Affichage du niveau d'étude (L1, L2, L3, M1, M2) -->
                <td><?php echo htmlspecialchars($row['niveau']); ?></td>
                <!-- Affichage du statut de l'inscription (En attente / Validé) -->
                <td><?php echo htmlspecialchars($row['statut']); ?></td>
                <!-- Lien pour télécharger le document PDF de l'étudiant -->
                <td><a href="uploads/<?php echo htmlspecialchars($row['document']); ?>" target="_blank">Voir PDF</a></td>
                <!-- Affichage de la photo de l'étudiant ou message si absent -->
                <td>
                    <?php if (!empty($row['photo'])): ?>
                        <!-- Image de la photo (60px de largeur) -->
                        <img src="<?php echo htmlspecialchars($row['photo']); ?>" width="60" alt="Photo">
                    <?php else: ?>
                        <!-- Message si pas de photo -->
                        Pas de photo
                    <?php endif; ?>
                </td>
                <!-- Colonne d'actions (validation) -->
                <td>
                    <?php if ($row['statut'] == 'En attente'): ?>
                        <!-- Lien pour valider l'inscription de l'étudiant -->
                        <a href="valider.php?id=<?php echo $row['id']; ?>" class="action" style="color: #d67c00; font-weight: bold;">Valider</a>
                    <?php else: ?>
                        <!-- Message si déjà validé -->
                        Validé
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <!-- Message si aucun étudiant n'a été inscrit -->
        <?php if ($result->num_rows == 0): ?>
            <!-- Texte centré gris indiquant qu'aucun étudiant n'est enregistré -->
            <p style="text-align: center; color: #ccc; margin-top: 30px;">Aucun étudiant inscrit pour le moment.</p>
        <?php endif; ?>
    </div>
</main>

</body>
</html>