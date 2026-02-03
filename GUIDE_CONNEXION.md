# 🔧 Guide de Dépannage - Problème de Connexion

## 🚨 Problème : `connexion.php` ne fonctionne pas

### 📋 Étapes de Diagnostic

#### 1. **Diagnostic Automatique**
Exécutez le script de diagnostic :
```
http://localhost/New%20folder%20(20)/debug-connexion.php
```

#### 2. **Vérifications Manuelles**

##### ✅ Base de Données
- [ ] La base de données `edushare` existe-t-elle ?
- [ ] La table `utilisateur` existe-t-elle ?
- [ ] Le compte admin existe-t-il ?

##### ✅ Configuration
- [ ] Les fichiers `config/config.php` et `config/database.php` existent-ils ?
- [ ] La connexion à la base de données fonctionne-t-elle ?

##### ✅ Compte Admin
- [ ] Email : `admin@edushare.dz`
- [ ] Mot de passe : `admin123`
- [ ] Statut : `actif`

### 🔧 Solutions par Type d'Erreur

#### **Erreur : "Base de données vide"**
```bash
# Solution 1 : Importer la base de données
http://localhost/New%20folder%20(20)/import-database.php

# Solution 2 : Créer le compte admin
http://localhost/New%20folder%20(20)/create-admin-account.php
```

#### **Erreur : "Compte admin non trouvé"**
```bash
# Exécuter le script de création
http://localhost/New%20folder%20(20)/create-admin-account.php
```

#### **Erreur : "Mot de passe incorrect"**
```bash
# Réinitialiser le mot de passe admin
http://localhost/New%20folder%20(20)/setup-admin.php
```

#### **Erreur : "Fichiers manquants"**
Vérifiez que tous ces fichiers existent :
- `config/config.php`
- `config/database.php`
- `includes/header.php`
- `includes/footer.php`

#### **Erreur : "Sessions PHP"**
Ajoutez au début de `connexion.php` :
```php
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/config.php';
// ... reste du code
```

### 🧪 Tests de Connexion

#### **Test 1 : Diagnostic Complet**
```
http://localhost/New%20folder%20(20)/debug-connexion.php
```

#### **Test 2 : Connexion avec Debug**
```
http://localhost/New%20folder%20(20)/connexion-fixed.php?debug=1
```

#### **Test 3 : Connexion Standard**
```
http://localhost/New%20folder%20(20)/connexion.php
```

### 📝 Messages d'Erreur Courants

| Erreur | Cause | Solution |
|--------|-------|----------|
| "Email ou mot de passe incorrect" | Compte inexistant ou mot de passe erroné | Vérifier les identifiants |
| "Erreur de connexion" | Problème de base de données | Vérifier la configuration DB |
| "Fichier non trouvé" | Fichiers manquants | Vérifier la structure du projet |
| "Session non initialisée" | Sessions PHP désactivées | Ajouter session_start() |

### 🔄 Réparation Automatique

#### **Script de Réparation Complète**
```php
<?php
// 1. Importer la base de données
include 'import-database.php';

// 2. Créer le compte admin
include 'create-admin-account.php';

// 3. Tester la connexion
header('Location: debug-connexion.php');
?>
```

### 📞 Support Technique

#### **Informations à Fournir**
1. Message d'erreur exact
2. Résultat du diagnostic (`debug-connexion.php`)
3. Version de PHP
4. Version de MySQL
5. Configuration XAMPP

#### **Fichiers de Log**
Vérifiez les logs d'erreur :
- XAMPP : `xampp/apache/logs/error.log`
- PHP : `xampp/php/logs/php_error_log`

### 🎯 Solution Rapide

Si rien ne fonctionne, exécutez dans l'ordre :

1. **Diagnostic** : `debug-connexion.php`
2. **Import DB** : `import-database.php`
3. **Créer Admin** : `create-admin-account.php`
4. **Tester** : `connexion-fixed.php?debug=1`

### 📋 Checklist de Vérification

- [ ] XAMPP démarré (Apache + MySQL)
- [ ] Base de données `edushare` créée
- [ ] Table `utilisateur` avec données
- [ ] Compte admin avec bon mot de passe
- [ ] Fichiers de configuration présents
- [ ] Sessions PHP activées
- [ ] URLs correctes (avec espaces encodés)

---

**💡 Conseil** : Commencez toujours par le diagnostic automatique pour identifier précisément le problème !





