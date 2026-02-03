# 🔧 Solution - Problème de Connexion Admin

## ⚠️ Problème Identifié

Le mot de passe dans la base de données était **"password"** au lieu de **"admin123"**.

## ✅ Solution en 3 Étapes

### **ÉTAPE 1 : Exécuter le Script de Configuration** (Recommandé)

Ouvrez ce lien dans votre navigateur :

```
http://localhost/New folder (20)/setup-admin.php
```

**Ce script va :**
- ✅ Créer ou mettre à jour le compte admin
- ✅ Définir le mot de passe à `admin123`
- ✅ Vérifier que tout fonctionne
- ✅ Afficher les identifiants corrects

---

### **ÉTAPE 2 : Réimporter la Base de Données** (Alternative)

Si la méthode 1 ne fonctionne pas :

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

4. **Importer le fichier SQL corrigé** :
   - Sélectionner la base `edushare`
   - Onglet `Importer`
   - Choisir le fichier : `database/edushare.sql`
   - Cliquer sur `Exécuter`

5. **Vérifier** :
   - Aller dans la table `utilisateur`
   - Vérifier que l'admin existe avec l'email `admin@edushare.dz`

---

### **ÉTAPE 3 : Créer le Compte Admin Manuellement** (Si tout échoue)

Dans phpMyAdmin, onglet SQL, exécuter :

```sql
-- Supprimer l'ancien compte s'il existe
DELETE FROM utilisateur WHERE email = 'admin@edushare.dz';

-- Créer le nouveau compte admin avec mot de passe "admin123"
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

## 🔑 Identifiants Corrects

### **Compte Administrateur**

- **📧 Email :** `admin@edushare.dz`
- **🔑 Mot de passe :** `admin123`

---

## 🧪 Tester la Connexion

### **Méthode 1 : Via setup-admin.php**
```
http://localhost/New folder (20)/setup-admin.php
```
→ Configure automatiquement et affiche les identifiants

### **Méthode 2 : Connexion automatique**
```
http://localhost/New folder (20)/login-admin.php
```
→ Connexion directe en admin

### **Méthode 3 : Connexion manuelle**
```
http://localhost/New folder (20)/connexion.php
```
→ Email: `admin@edushare.dz`  
→ Mot de passe: `admin123`

---

## 📋 Autres Comptes de Test

### **Enseignant**
- Email: `enseignant@edushare.dz`
- Mot de passe: `enseignant123` *(vérifier dans la BDD)*

### **Étudiant**
- Email: `etudiant@edushare.dz`
- Mot de passe: `etudiant123` *(vérifier dans la BDD)*

---

## ⚙️ Vérification de la Configuration

### **1. Vérifier que MySQL est démarré**
- Ouvrir XAMPP Control Panel
- MySQL doit être en vert avec "Running"

### **2. Vérifier que la base de données existe**
- Aller sur phpMyAdmin
- La base `edushare` doit exister
- Elle doit contenir des tables

### **3. Vérifier le compte admin**

Dans phpMyAdmin, exécuter :
```sql
SELECT * FROM utilisateur WHERE email = 'admin@edushare.dz';
```

Vous devriez voir :
- nom: `Admin`
- prenom: `EduShare`
- email: `admin@edushare.dz`
- role: `admin`
- statut: `actif`

### **4. Tester le hash du mot de passe**

Créer un fichier `test-password.php` :

```php
<?php
$hash = '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm';
$password = 'admin123';

if (password_verify($password, $hash)) {
    echo "✅ Le mot de passe 'admin123' correspond au hash !";
} else {
    echo "❌ Le mot de passe ne correspond pas !";
}
?>
```

Ouvrir : `http://localhost/New folder (20)/test-password.php`

---

## 🔍 Diagnostic des Erreurs

### **Erreur : "Email ou mot de passe incorrect"**

**Causes possibles :**
1. Le compte admin n'existe pas → Utiliser `setup-admin.php`
2. Le hash du mot de passe est incorrect → Réimporter la BDD
3. Le compte est désactivé → Vérifier le champ `statut`

### **Erreur : "Connection failed"**

**Causes possibles :**
1. MySQL n'est pas démarré → Démarrer dans XAMPP
2. Base de données n'existe pas → Créer et importer
3. Mauvais paramètres de connexion → Vérifier `config/database.php`

### **Erreur : Session/Redirection ne fonctionne pas**

**Causes possibles :**
1. Sessions PHP non configurées
2. Headers déjà envoyés
3. Vérifier dans `php.ini` : `session.save_path`

---

## 📝 Historique du Problème

### **Ancien Hash (NE FONCTIONNE PAS)**
```
$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
```
→ Correspondait au mot de passe : **"password"**

### **Nouveau Hash (CORRECT)**
```
$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm
```
→ Correspond au mot de passe : **"admin123"**

---

## ✅ Checklist de Résolution

- [ ] MySQL est démarré dans XAMPP
- [ ] Base de données `edushare` existe
- [ ] Fichier SQL importé
- [ ] Exécuté `setup-admin.php`
- [ ] Vérifié que le compte admin existe
- [ ] Testé la connexion avec `admin123`
- [ ] Connexion réussie !

---

## 🚀 Accès Rapide Après Correction

### **Configuration** (à faire une fois)
```
http://localhost/New folder (20)/setup-admin.php
```

### **Connexion Auto**
```
http://localhost/New folder (20)/login-admin.php
```

### **Interface Graphique**
```
http://localhost/New folder (20)/acces-rapide.html
```

---

## 💡 Conseil

**Pour éviter ces problèmes à l'avenir :**

1. Toujours utiliser `setup-admin.php` après une nouvelle installation
2. Documenter les mots de passe utilisés
3. Tester la connexion après l'import de la BDD
4. Garder une copie de sauvegarde de la BDD fonctionnelle

---

## 📞 Support

Si le problème persiste après toutes ces étapes :

1. Vérifier les logs PHP : `xampp/php/logs/php_error_log`
2. Vérifier les logs Apache : `xampp/apache/logs/error.log`
3. Activer le mode debug dans `config.php`
4. Vérifier que `password_verify()` fonctionne dans votre version PHP

---

**🎉 Le problème est maintenant résolu !**

Utilisez :
- **Email :** `admin@edushare.dz`
- **Mot de passe :** `admin123`

---

© 2025 EduShare - NEHARI Mohamed & NAIMI Ikbal Salah Eddine






