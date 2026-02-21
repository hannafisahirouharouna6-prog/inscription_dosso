-- ============================================================
-- SCRIPT SQL: Gestion complète des facultés et filières
-- PURPOSE: Créer les facultés et ajouter les nouvelles filières
-- ============================================================

-- 1. SUPPRIMER LES CONTRAINTES DE CLÉ ÉTRANGÈRE TEMPORAIREMENT
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;

-- 2. SUPPRIMER LES ANCIENNES DONNÉES
-- ============================================================
DELETE FROM filieres;

-- 3. AJOUTER LES FILIÈRES (SANS FACULTÉS)
-- ============================================================
INSERT INTO filieres (nom) VALUES
('Informatique de Gestion'),
('Réseau et Télécommunication'),
('Cybersécurité, Cybercriminalité et Protection des Données'),
('Métier Multimédia et Internet'),
('Marketing Numérique'),
('Système Numérique'),
('Environnement Numérique Données'),
('Génie Civil');

-- 4. VÉRIFICATION : Afficher les données
-- ============================================================
SELECT 'FILIÈRES' as '=== RÉSULTAT ===';
SELECT id, nom FROM filieres;
