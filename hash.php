<?php
// ============================================================
// FILE: hash.php
// PURPOSE: Génération d'un hash sécurisé pour un mot de passe
// NOTE: Fichier de test - À UTILISER UNE SEULE FOIS
// ============================================================

// Génération d'un hash sécurisé du mot de passe "97675730"
// PASSWORD_DEFAULT utilise bcrypt (algorithme de hachage sécurisé)
// Utilisez ce script pour générer un hash, puis copiez-le en base de données
echo password_hash("97675730", PASSWORD_DEFAULT);
?>