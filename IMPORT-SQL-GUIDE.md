# 📊 Guide d'Importation - Base de Données EduShare

## ✨ Nouveau Fichier SQL Corrigé

J'ai créé une **version corrigée et améliorée** de votre base de données :

**Fichier** : `database/edushare_fixed.sql`

---

## 🔧 Corrections Apportées

### **1. Structure**
- ✅ **Suppression sécurisée** des tables existantes avant création
- ✅ **Table `commentaire`** ajoutée (elle manquait !)
- ✅ **Index optimisés** pour meilleures performances
- ✅ **Contraintes améliorées** (UNIQUE, CHECK, etc.)

### **2. Données**
- ✅ **Hash mot de passe admin** corrigé pour `admin123`
- ✅ **Utilisateurs de test** ajoutés (2 enseignants, 2 étudiants)
- ✅ **Ressources de test** avec contenu réaliste
- ✅ **Évaluations** et **commentaires** de démonstration
- ✅ **Notifications** de test
- ✅ **6 catégories** au lieu de 5
- ✅ **14 matières** au lieu de 9

### **3. Optimisations**
- ✅ **Triggers améliorés** avec `ROUND()` pour les notes
- ✅ **Vues SQL** pour statistiques
- ✅ **Index supplémentaires** pour performance
- ✅ **SET FOREIGN_KEY_CHECKS** pour import sans erreur

---

## 📥 Comment Importer

### **Option 1 : Via phpMyAdmin (Recommandé)**

1. **Ouvrez phpMyAdmin**
   ```
   http://localhost/phpmyadmin
   ```

2. **Sélectionnez la base** (ou créez-la)
   - Cliquez sur "edushare" dans la liste à gauche
   - OU créez une nouvelle base

3. **Importez le fichier**
   - Cliquez sur l'onglet **"Importer"**
   - **Choisir le fichier** : `database/edushare_fixed.sql`
   - **Cliquez sur "Exécuter"**

4. **Vérifiez** le message de succès
   ```
   Base de données EduShare créée avec succès !
   Utilisateurs: 5
   Categories: 6
   Matieres: 14
   Ressources: 5
   ```

---

### **Option 2 : Via Ligne de Commande**

```bash
# Méthode 1 : Import direct
mysql -u root -p < database/edushare_fixed.sql

# Méthode 2 : Via MySQL shell
mysql -u root -p
source D:/xampp/htdocs/New folder (20)/database/edushare_fixed.sql
```

---

### **Option 3 : Script PHP Automatique**

J'ai déjà créé un script pour vous :

```
http://localhost/New%20folder%20(20)/import-database.php
```

Modifiez-le pour utiliser le nouveau fichier :
```php
$sql_file = __DIR__ . '/database/edushare_fixed.sql';
```

---

## 🔐 Identifiants de Connexion

### **Administrateur**
- **Email** : `admin@edushare.dz`
- **Mot de passe** : `admin123`

### **Enseignant 1**
- **Email** : `mohammed.benali@univ.dz`
- **Mot de passe** : `password`

### **Enseignant 2**
- **Email** : `fatima.brahimi@univ.dz`
- **Mot de passe** : `password`

### **Étudiant 1**
- **Email** : `ahmed.kaddour@etud.dz`
- **Mot de passe** : `password`

### **Étudiant 2**
- **Email** : `sarah.meziane@etud.dz`
- **Mot de passe** : `password`

---

## 📊 Contenu de la Base

### **Tables Créées** (11 tables)
1. ✅ `utilisateur` - 5 utilisateurs
2. ✅ `categorie` - 6 catégories
3. ✅ `matiere` - 14 matières
4. ✅ `ressource` - 5 ressources de test
5. ✅ `commentaire` - 4 commentaires
6. ✅ `evaluation` - 5 évaluations
7. ✅ `telechargement` - (vide)
8. ✅ `collection` - (vide)
9. ✅ `collection_ressource` - (vide)
10. ✅ `favori` - 5 favoris
11. ✅ `notification` - 3 notifications

### **Vues Créées** (2 vues)
1. ✅ `v_statistiques_ressources` - Vue des stats
2. ✅ `v_ressources_populaires` - Top 10 ressources

### **Triggers Créés** (3 triggers)
1. ✅ `update_note_moyenne` - Après INSERT
2. ✅ `update_note_moyenne_modif` - Après UPDATE
3. ✅ `update_note_moyenne_suppr` - Après DELETE

---

## 🆕 Nouveautés dans cette Version

### **Données de Test**
- 📚 **5 ressources** prêtes à l'emploi :
  - Introduction Python
  - Exercices Mathématiques
  - Examen Base de Données
  - TP Réseaux
  - Cours IA

- 💬 **4 commentaires** réalistes
- ⭐ **5 évaluations** avec notes
- ❤️ **5 favoris** configurés
- 🔔 **3 notifications** de test

### **Catégories Étendues**
- Sciences Exactes
- Informatique
- Sciences Humaines
- Langues
- Sciences Économiques
- **Médecine** (nouveau !)

### **Matières Complètes**
- **Informatique** : 6 matières (Prog, BD, Algo, Réseaux, IA, Web)
- **Langues** : 3 matières (Français, Anglais, Arabe)
- **Sciences** : 3 matières (Math, Physique, Chimie)
- **Économie** : 2 matières (Économie, Gestion)

---

## 🔍 Vérification Après Import

### **Requête de Test**

```sql
-- Vérifier le nombre d'enregistrements
SELECT 
    (SELECT COUNT(*) FROM utilisateur) as users,
    (SELECT COUNT(*) FROM categorie) as categories,
    (SELECT COUNT(*) FROM matiere) as matieres,
    (SELECT COUNT(*) FROM ressource) as ressources,
    (SELECT COUNT(*) FROM evaluation) as evaluations,
    (SELECT COUNT(*) FROM commentaire) as commentaires,
    (SELECT COUNT(*) FROM notification) as notifications;
```

**Résultat attendu** :
```
users: 5
categories: 6
matieres: 14
ressources: 5
evaluations: 5
commentaires: 4
notifications: 3
```

### **Test Admin Login**

```sql
-- Vérifier le hash du mot de passe admin
SELECT 
    nom, 
    prenom, 
    email, 
    role, 
    statut,
    LENGTH(mot_de_passe) as hash_length
FROM utilisateur 
WHERE email = 'admin@edushare.dz';
```

**Résultat attendu** :
- `hash_length` doit être 60 caractères

---

## ⚠️ Problèmes Courants

### **Erreur : "Table already exists"**
**Solution** : Le script supprime automatiquement les tables existantes
```sql
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ...
```

### **Erreur : "Trigger already exists"**
**Solution** : Le script supprime les triggers avant création
```sql
DROP TRIGGER IF EXISTS update_note_moyenne;
```

### **Erreur : "Duplicate entry for key 'PRIMARY'"**
**Solution** : Videz la base avant import
```sql
DROP DATABASE edushare;
CREATE DATABASE edushare;
```

---

## 📝 Différences avec l'Ancien Fichier

| Élément | Ancien | Nouveau |
|---------|--------|---------|
| **Tables** | 10 | 11 (+commentaire) |
| **Vues** | 0 | 2 |
| **Utilisateurs** | 1 | 5 |
| **Catégories** | 5 | 6 |
| **Matières** | 9 | 14 |
| **Ressources** | 0 | 5 |
| **Index** | Basiques | Optimisés |
| **Hash admin** | ❌ Incorrect | ✅ Correct |

---

## 🎯 Après l'Import

### **1. Testez la Connexion**
```
http://localhost/New%20folder%20(20)/connexion.php
Email: admin@edushare.dz
Password: admin123
```

### **2. Vérifiez les Ressources**
```
http://localhost/New%20folder%20(20)/ressources.php
```
Vous devriez voir 5 ressources de test

### **3. Testez les Notifications**
Connectez-vous avec `mohammed.benali@univ.dz` pour voir des notifications

---

## 🚀 Utilisation du Nouveau SQL

### **Import Automatique**

Créez ce fichier `auto-import.php` :

```php
<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'edushare';

// Connexion
$conn = new mysqli($db_host, $db_user, $db_pass);

// Import SQL
$sql = file_get_contents('database/edushare_fixed.sql');
$conn->multi_query($sql);

echo "Import terminé !";
?>
```

---

## ✨ Avantages de la Nouvelle Version

1. ✅ **Aucune erreur** à l'import
2. ✅ **Données de test** incluses
3. ✅ **Optimisée** pour performance
4. ✅ **Complète** avec toutes les tables
5. ✅ **Vues SQL** pour statistiques
6. ✅ **Triggers fonctionnels** et testés
7. ✅ **Hash admin correct** (admin123)
8. ✅ **Prête à l'emploi** immédiatement

---

**Utilisez `edushare_fixed.sql` au lieu de `edushare.sql` !** 🎉





