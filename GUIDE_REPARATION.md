# 🔧 Guide de Réparation - Problème de Connexion

## 🚨 Problème Identifié

Le message d'erreur indique que **le compte admin n'existe pas** dans la base de données.

---

## ✅ SOLUTION EN 3 ÉTAPES

### **ÉTAPE 1 : Importer la Base de Données** ⭐ (OBLIGATOIRE)

**Ouvrez ce lien pour importer automatiquement :**
```
http://localhost/New folder (20)/import-database.php
```

**Ce script va :**
- ✅ Créer la base de données `edushare`
- ✅ Importer toutes les tables
- ✅ Créer le compte admin
- ✅ Vérifier que tout fonctionne

---

### **ÉTAPE 2 : Configurer le Compte Admin**

**Après l'import, ouvrez :**
```
http://localhost/New folder (20)/create-admin-account.php
```

**Ce script va :**
- ✅ Vérifier que le compte admin existe
- ✅ Mettre à jour le mot de passe
- ✅ Tester la connexion

---

### **ÉTAPE 3 : Tester la Connexion**

**Maintenant vous pouvez vous connecter avec :**

- **📧 Email :** `admin@edushare.dz`
- **🔑 Mot de passe :** `admin123`

**Liens de test :**
- Connexion auto : `http://localhost/New folder (20)/login-admin.php`
- Connexion manuelle : `http://localhost/New folder (20)/connexion.php`

---

## 🛠️ SOLUTION MANUELLE (Si les scripts ne fonctionnent pas)

### **Option A : Via phpMyAdmin**

1. **Ouvrir phpMyAdmin** : `http://localhost/phpmyadmin`

2. **Supprimer l'ancienne base** (si elle existe) :
   - Cliquer sur `edushare`
   - Onglet `Opérations`
   - Cliquer sur `Supprimer la base de données`

3. **Créer une nouvelle base** :
   - Cliquer sur `Nouvelle base de données`
   - Nom : `edushare`
   - Interclassement : `utf8mb4_unicode_ci`
   - Cliquer sur `Créer`

4. **Importer le fichier SQL** :
   - Sélectionner la base `edushare`
   - Onglet `Importer`
   - Choisir le fichier : `database/edushare.sql`
   - Cliquer sur `Exécuter`

5. **Vérifier** :
   - Aller dans la table `utilisateur`
   - Vérifier qu'il y a un compte avec l'email `admin@edushare.dz`

---

### **Option B : Créer le Compte Admin Manuellement**

Si la base existe mais pas le compte admin, dans phpMyAdmin, onglet SQL :

```sql
-- Supprimer l'ancien compte s'il existe
DELETE FROM utilisateur WHERE email = 'admin@edushare.dz';

-- Créer le nouveau compte admin
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut, date_inscription) 
VALUES (
    'Admin', 
    'EduShare', 
    'admin@edushare.dz', 
    '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm',
    'admin', 
    'actif',
    NOW()
);
```

---

## 🔍 VÉRIFICATIONS

### **1. Vérifier que MySQL fonctionne**
- Ouvrir XAMPP Control Panel
- MySQL doit être en vert avec "Running"

### **2. Vérifier que la base existe**
- Aller sur phpMyAdmin
- La base `edushare` doit apparaître dans la liste

### **3. Vérifier les tables**
- Sélectionner la base `edushare`
- Vous devriez voir plusieurs tables (utilisateur, ressource, etc.)

### **4. Vérifier le compte admin**
- Aller dans la table `utilisateur`
- Chercher un enregistrement avec l'email `admin@edushare.dz`

---

## 🎯 ORDRE DES ÉTAPES RECOMMANDÉ

1. **D'abord** : `import-database.php` (importe tout)
2. **Ensuite** : `create-admin-account.php` (configure l'admin)
3. **Enfin** : `login-admin.php` (test de connexion)

---

## ⚠️ ERREURS COURANTES

### **"Connection failed"**
- Vérifier que MySQL est démarré dans XAMPP
- Redémarrer XAMPP si nécessaire

### **"Base de données n'existe pas"**
- Exécuter `import-database.php`
- Ou créer manuellement dans phpMyAdmin

### **"Table utilisateur n'existe pas"**
- Le fichier SQL n'a pas été importé correctement
- Réessayer l'import complet

### **"Compte admin n'existe pas"**
- Exécuter `create-admin-account.php`
- Ou créer manuellement avec la requête SQL

---

## 📁 FICHIERS DE RÉPARATION

J'ai créé ces fichiers pour vous aider :

1. ✅ **`import-database.php`** - Import automatique de la base
2. ✅ **`create-admin-account.php`** - Création du compte admin
3. ✅ **`GUIDE_REPARATION.md`** - Ce guide
4. ✅ **`database/edushare.sql`** - Base de données corrigée

---

## 🚀 SOLUTION RAPIDE

**Pour résoudre rapidement :**

1. Ouvrez : `http://localhost/New folder (20)/import-database.php`
2. Attendez que l'import se termine
3. Ouvrez : `http://localhost/New folder (20)/create-admin-account.php`
4. Testez : `http://localhost/New folder (20)/login-admin.php`

**C'est tout ! 🎉**

---

## 📞 SUPPORT

Si rien ne fonctionne :

1. Vérifiez que XAMPP fonctionne
2. Vérifiez les logs d'erreur PHP
3. Essayez la méthode manuelle avec phpMyAdmin
4. Redémarrez XAMPP complètement

---

**Essayez d'abord `import-database.php` - ça va tout résoudre ! 🚀**

---

© 2025 EduShare - NEHARI Mohamed & NAIMI Ikbal Salah Eddine





