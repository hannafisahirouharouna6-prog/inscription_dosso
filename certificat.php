<?php
// ============================================================
// FILE: certificat.php
// PURPOSE: Génération d'un certificat d'inscription en PDF
// REQUIREMENT: Bibliothèque FPDF dans le dossier /fpdf/
// ============================================================

// Inclusion de la librairie FPDF pour la génération de PDF
// IMPORTANT: Assurez-vous que le dossier 'fpdf' existe avec le fichier fpdf.php
require 'fpdf/fpdf.php';

// Inclusion du fichier de configuration de la base de données
include 'config.php';

// ============================================================
// Récupération et validation des données de l'étudiant
// ============================================================

// Récupération du matricule depuis les paramètres GET (?matricule=XXXXX)
// Si non fourni, la valeur par défaut est une chaîne vide
$matricule = $_GET['matricule'] ?? '';

// Vérification que le matricule n'est pas vide
if (empty($matricule)) {
    // Arrêt du script avec affichage du message d'erreur
    die('Matricule manquant.');
}

// Préparation de la requête SELECT sécurisée pour récupérer l'étudiant
$stmt = $conn->prepare("SELECT * FROM etudiants WHERE matricule = ?");

// Liaison du paramètre string (s) au matricule fourni
$stmt->bind_param("s", $matricule);

// Exécution de la requête préparée
$stmt->execute();

// Récupération du résultat
$result = $stmt->get_result();

// Récupération des données de l'étudiant sous forme de tableau associatif
$e = $result->fetch_assoc();

// Vérification que l'étudiant a bien été trouvé
if (!$e) {
    // Arrêt du script si l'étudiant n'existe pas
    die('Étudiant non trouvé.');
}

// ============================================================
// Classe PDF personnalisée héritant de FPDF
// ============================================================
class PDF extends FPDF {
    // Fonction Header() appelée automatiquement en haut de chaque page
    function Header() {
        // Insertion du logo UDO (position 10mm gauche, 6mm haut, 30mm largeur)
        $this->Image('logo_udo.png', 10, 6, 30);
        
        // Définition de la police pour le titre (Arial, Gras, 20pt)
        $this->SetFont('Arial', 'B', 20);
        
        // Affichage du titre centré sur la largeur complète de la page
        $this->Cell(0, 10, 'UNIVERSITE DE DOSSO', 0, 1, 'C');
        
        // Ajout d'un espace vertical de 5mm
        $this->Ln(5);
    }

    // Fonction Footer() appelée automatiquement en bas de chaque page
    function Footer() {
        // Positionnement du curseur à 15mm du bas de la page
        $this->SetY(-15);
        
        // Définition de la police pour le pied de page (Arial, Italique, 8pt)
        $this->SetFont('Arial', 'I', 8);
        
        // Affichage du numéro de page centré (Page X / Y)
        // PageNo() = page actuelle, {nb} est remplacé par le nombre total de pages
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// ============================================================
// Création et génération du certificat PDF
// ============================================================

// Instanciation de la classe PDF personnalisée
$pdf = new PDF();

// Alias pour le nombre total de pages (utilisé dans le Footer)
$pdf->AliasNbPages();

// Ajout d'une nouvelle page au document PDF
$pdf->AddPage();

// Définition de la police pour le titre (Arial, Gras, 16pt)
$pdf->SetFont('Arial', 'B', 16);

// Affichage du titre du certificat centré
$pdf->Cell(0, 10, 'CERTIFICAT D\'INSCRIPTION', 0, 1, 'C');

// Ajout d'un espace vertical de 15mm
$pdf->Ln(15);

// Définition de la police pour le contenu (Arial, Normal, 12pt)
$pdf->SetFont('Arial', '', 12);

// Affichage des informations de l'étudiant
// htmlspecialchars() pour éviter les problèmes avec les caractères spéciaux
$pdf->Cell(0, 10, "Matricule : " . htmlspecialchars($e['matricule']), 0, 1);
$pdf->Cell(0, 10, "Nom complet : " . htmlspecialchars($e['prenom']) . " " . htmlspecialchars($e['nom']), 0, 1);
$pdf->Cell(0, 10, "Date de naissance : " . htmlspecialchars($e['date_naissance']), 0, 1);
$pdf->Cell(0, 10, "Sexe : " . htmlspecialchars($e['sexe']), 0, 1);
$pdf->Cell(0, 10, "Téléphone : " . htmlspecialchars($e['telephone']), 0, 1);
$pdf->Cell(0, 10, "Email : " . htmlspecialchars($e['email']), 0, 1);
$pdf->Cell(0, 10, "Faculté : " . htmlspecialchars($e['faculte']), 0, 1);
$pdf->Cell(0, 10, "Filière : " . htmlspecialchars($e['filiere']), 0, 1);
$pdf->Cell(0, 10, "Niveau : " . htmlspecialchars($e['niveau']), 0, 1);
$pdf->Cell(0, 10, "Date d'inscription : " . htmlspecialchars($e['date_inscription']), 0, 1);

// Ajout d'un espace vertical de 20mm avant le statut
$pdf->Ln(20);

// Définition de la police pour le statut (Arial, Gras, 12pt)
$pdf->SetFont('Arial', 'B', 12);

// Affichage du statut de l'inscription centré
$pdf->Cell(0, 10, "Statut : " . htmlspecialchars($e['statut']), 0, 1, 'C');

// ============================================================
// Téléchargement du PDF
// ============================================================

// Output('D', ...) force le téléchargement direct du fichier
// 'D' = Download (téléchargement)
// 'I' = Inline (affichage dans le navigateur)
// Le second paramètre est le nom du fichier téléchargé
$pdf->Output('D', 'certificat_' . htmlspecialchars($matricule) . '.pdf');

// ============================================================
// Fermeture des ressources
// ============================================================

// Fermeture du prepared statement
$stmt->close();

// Fermeture de la connexion à la base de données
$conn->close();
?>