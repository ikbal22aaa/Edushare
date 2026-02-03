# 🔐 Guide d'Accès Administrateur - EduShare

## 🚀 Méthode Rapide (1 Clic)

### **Option 1: Connexion Automatique**

J'ai créé un fichier de connexion rapide pour vous. Ouvrez simplement :

```
http://localhost/New folder (20)/login-admin.php
```

Ou si vous avez renommé le dossier :

```
http://localhost/edushare/login-admin.php
```

**✅ Vous serez connecté automatiquement en tant qu'admin !**

---

## 📝 Méthode Manuelle

### **Étape 1: Aller à la page de connexion**

```
http://localhost/New folder (20)/connexion.php
```

### **Étape 2: Entrer les identifiants**

- **📧 Email :** `admin@edushare.dz`
- **🔑 Mot de passe :** `admin123`

### **Étape 3: Cliquer sur "Se connecter"**

Vous serez redirigé automatiquement vers le tableau de bord admin.

---

## 🎯 Pages Admin Disponibles

Une fois connecté, vous pouvez accéder à :

### **1. Tableau de bord**
```
http://localhost/New folder (20)/admin/dashboard.php
```
- Vue d'ensemble des statistiques
- Graphiques et métriques
- Activité récente

### **2. Gestion des utilisateurs**
```
http://localhost/New folder (20)/admin/gestion-utilisateurs.php
```
- Liste des utilisateurs
- Activer/Désactiver des comptes
- Modifier les rôles
- Supprimer des utilisateurs

### **3. Validation des ressources**
```
http://localhost/New folder (20)/admin/validation-ressources.php
```
- Ressources en attente
- Approuver/Rejeter
- Gérer les publications

---

## 🔑 Tous les Comptes de Test

### **👨‍💼 Administrateur**
- Email: `admin@edushare.dz`
- Mot de passe: `admin123`
- Rôle: Administration complète

### **👨‍🏫 Enseignant**
- Email: `enseignant@edushare.dz`
- Mot de passe: `enseignant123`
- Rôle: Publier des ressources

### **👨‍🎓 Étudiant**
- Email: `etudiant@edushare.dz`
- Mot de passe: `etudiant123`
- Rôle: Consulter et télécharger

---

## ⚠️ Problèmes Courants

### **Problème 1: "Email ou mot de passe incorrect"**

**Solution A: Vérifier la base de données**

1. Ouvrir phpMyAdmin : `http://localhost/phpmyadmin`
2. Sélectionner la base `edushare`
3. Aller dans la table `utilisateur`
4. Vérifier si le compte admin existe

**Solution B: Créer le compte admin manuellement**

Dans phpMyAdmin, onglet SQL, exécuter :

```sql
-- Supprimer l'ancien compte admin s'il existe
DELETE FROM utilisateur WHERE email = 'admin@edushare.dz';

-- Créer un nouveau compte admin
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut, date_inscription) 
VALUES (
    'Admin', 
    'EduShare', 
    'admin@edushare.dz', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin', 
    'actif',
    NOW()
);
```

**Note:** Ce mot de passe hashé correspond à `password`

---

### **Problème 2: Base de données vide**

**Solution: Importer la base de données**

1. Ouvrir phpMyAdmin
2. Créer une base nommée `edushare` (si elle n'existe pas)
3. Sélectionner la base
4. Cliquer sur **Importer**
5. Choisir le fichier `database/edushare.sql`
6. Cliquer sur **Exécuter**

---

### **Problème 3: Redirection après connexion ne fonctionne pas**

**Solution: Vérifier config.php**

Le fichier `config/config.php` doit avoir les bonnes URLs.

---

### **Problème 4: Session perdue / Déconnexion automatique**

**Solution:**

1. Vérifier que les sessions PHP fonctionnent
2. Dans `php.ini`, vérifier :
   ```ini
   session.save_path = "C:/xampp/tmp"
   ```
3. Redémarrer Apache dans XAMPP

---

## 🔐 Changer le Mot de Passe Admin

### **Méthode 1: Via phpMyAdmin**

```sql
UPDATE utilisateur 
SET mot_de_passe = '$2y$10$NOUVEAU_HASH_ICI' 
WHERE email = 'admin@edushare.dz';
```

### **Méthode 2: Générer un nouveau hash**

Créer un fichier `generer-password.php` :

```php
<?php
$password = 'VotreNouveauMotDePasse';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash: " . $hash;
?>
```

Ouvrir : `http://localhost/New folder (20)/generer-password.php`

Copier le hash généré et l'utiliser dans la requête SQL ci-dessus.

---

## 📊 Fonctionnalités Admin

### **Dashboard (Tableau de bord)**
- ✅ Statistiques globales
- ✅ Graphiques d'activité
- ✅ Ressources récentes
- ✅ Utilisateurs actifs

### **Gestion Utilisateurs**
- ✅ Liste complète
- ✅ Recherche et filtres
- ✅ Activer/Désactiver
- ✅ Modifier rôle
- ✅ Supprimer compte

### **Validation Ressources**
- ✅ File d'attente
- ✅ Prévisualisation
- ✅ Approuver/Rejeter
- ✅ Commentaires admin

---

## 🛡️ Sécurité

### **⚠️ IMPORTANT - Pour Production**

1. **Supprimer `login-admin.php`** - Connexion auto non sécurisée
2. **Changer les mots de passe** - Ne pas utiliser `admin123`
3. **Activer HTTPS** - Sécuriser les connexions
4. **Limiter les tentatives** - Anti brute-force
5. **2FA recommandé** - Double authentification

---

## 📁 Structure des Dossiers Admin

```
admin/
├── dashboard.php          # Tableau de bord principal
├── gestion-utilisateurs.php  # Gestion des utilisateurs
├── validation-ressources.php # Validation des ressources
├── sidebar.php            # Menu latéral admin
└── traiter-ressource.php  # Traitement des actions
```

---

## 🔄 Déconnexion

Pour vous déconnecter :

```
http://localhost/New folder (20)/deconnexion.php
```

Ou cliquez sur le menu utilisateur → Déconnexion

---

## ✅ Checklist de Vérification

Avant d'essayer de vous connecter :

- [ ] XAMPP Apache est démarré
- [ ] XAMPP MySQL est démarré
- [ ] Base de données `edushare` existe
- [ ] Table `utilisateur` contient des données
- [ ] Compte admin existe (email: admin@edushare.dz)
- [ ] Sessions PHP fonctionnent

---

## 🚀 Accès Rapide - Résumé

### **Le Plus Rapide:**
```
http://localhost/New folder (20)/login-admin.php
```
→ Connexion automatique admin

### **Connexion Manuelle:**
```
http://localhost/New folder (20)/connexion.php
```
→ Email: `admin@edushare.dz`  
→ Mot de passe: `admin123`

### **Dashboard Direct:**
```
http://localhost/New folder (20)/admin/dashboard.php
```
→ (Nécessite d'être connecté)

---

## 💡 Conseils

1. **Bookmarker** la page de connexion
2. **Sauvegarder** les identifiants
3. **Tester** toutes les fonctionnalités
4. **Consulter** les logs en cas d'erreur

---

## 📞 Support

Si vous rencontrez des problèmes :

1. ✅ Vérifier que MySQL est démarré
2. ✅ Vérifier que la base de données existe
3. ✅ Utiliser `login-admin.php` pour test rapide
4. ✅ Consulter les erreurs dans phpMyAdmin
5. ✅ Vérifier les logs Apache : `xampp/apache/logs/error.log`

---

**🎉 Vous êtes prêt à administrer EduShare !**

---

© 2025 EduShare - Développé par NEHARI Mohamed & NAIMI Ikbal Salah Eddine






