# ✅ Gestion des Filières (mise à jour)

Ce dépôt a été simplifié pour ne conserver qu'une seule table `filieres` (schéma minimal: `id`, `nom`). Les notions de `facultés` et la colonne `faculte_id` ont été retirées du schéma applicatif.

## 📋 Les 8 Filières Incluses

1. Informatique de Gestion
2. Réseau et Télécommunication
3. Cybersécurité, Cybercriminalité et Protection des Données
4. Métier Multimédia et Internet
5. Marketing Numérique
6. Système Numérique
7. Environnement Numérique Données
8. Génie Civil

## 🚀 Utilisation

1. Initialisez la base (crée la table `filieres` si nécessaire et insère les 8 filières):

```
http://localhost/inscription_dosso/setup_filieres.php
```

2. Vérifiez les filières:

```
http://localhost/inscription_dosso/diagnostic_filieres.php
```

3. Accédez au formulaire d'inscription:

```
http://localhost/inscription_dosso/inscription.html
```

## 🔧 Notes techniques

- La table `filieres` attend désormais uniquement les colonnes `id` et `nom`.
- Le script `setup_schema_and_data.php` contient des étapes pour supprimer la colonne `faculte_id` et la table `facultes` si elles existent (migration sûre).

## 📞 Support

Si les filières n'apparaissent pas:

1. Vérifiez `config.php` (connexion DB)
2. Exécutez `setup_filieres.php` pour recréer les filières
3. Consultez `diagnostic_filieres.php` pour voir l'état actuel

---

Merci — la base et le code sont maintenant alignés sur un modèle filières-only.
