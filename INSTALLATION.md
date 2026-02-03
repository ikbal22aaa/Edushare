# Guide d'Installation - EduShare

## Configuration Système Requise

### Logiciels nécessaires
- **XAMPP** 7.4+ (ou WAMP/LAMP équivalent)
  - Apache 2.4+
  - PHP 7.4+
  - MySQL 5.7+ / MariaDB 10.4+
- **Navigateur web moderne** (Chrome, Firefox, Edge)

### Ressources système
- **Espace disque:** 500 MB minimum (pour l'application + uploads)
- **RAM:** 2 GB minimum
- **Processeur:** Compatible 32/64 bits

---

## Installation Pas à Pas

### Étape 1: Installation de XAMPP

1. **Télécharger XAMPP**
   - Aller sur https://www.apachefriends.org/
   - Télécharger la version pour Windows (PHP 7.4+)
   - Exécuter l'installateur

2. **Installer XAMPP**
   - Choisir les composants: Apache, MySQL, PHP, phpMyAdmin
   - Installer dans `C:\xampp` (recommandé)
   - Terminer l'installation

3. **Démarrer les services**
   - Ouvrir le panneau de contrôle XAMPP
   - Démarrer **Apache**
   - Démarrer **MySQL**
   - Vérifier que les ports 80 et 3306 sont actifs

### Étape 2: Préparation des fichiers

1. **Télécharger le projet**
   ```
   Télécharger le dossier complet "edushare"
   ```

2. **Placer les fichiers**
   - Copier le dossier `edushare` dans `C:\xampp\htdocs\`
   - Le chemin final doit être: `C:\xampp\htdocs\edushare\`

### Étape 3: Configuration de la Base de Données

1. **Accéder à phpMyAdmin**
   - Ouvrir votre navigateur
   - Aller sur: http://localhost/phpmyadmin
   - Se connecter (par défaut: utilisateur = root, pas de mot de passe)

2. **Créer la base de données**
   - Cliquer sur "Nouvelle base de données"
   - Nom: `edushare`
   - Interclassement: `utf8mb4_unicode_ci`
   - Cliquer sur "Créer"

3. **Importer les tables**
   - Sélectionner la base `edushare`
   - Cliquer sur l'onglet "Importer"
   - Choisir le fichier: `C:\xampp\htdocs\edushare\database\edushare.sql`
   - Cliquer sur "Exécuter"
   - Vérifier que toutes les tables ont été créées

### Étape 4: Configuration de l'application

1. **Vérifier la configuration de la base de données**
   - Ouvrir: `edushare\config\database.php`
   - Vérifier les paramètres:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'edushare');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
   - Si votre configuration MySQL est différente, ajuster ces valeurs

2. **Créer les dossiers d'upload**
   - Les dossiers devraient déjà exister, sinon les créer:
   ```
   edushare\uploads\
   edushare\uploads\avatars\
   ```

3. **Vérifier les permissions**
   - Sur Windows avec XAMPP, les permissions sont généralement correctes
   - Les dossiers `uploads` et `uploads/avatars` doivent être accessibles en écriture

### Étape 5: Premier accès à l'application

1. **Ouvrir l'application**
   - Dans votre navigateur, aller sur: http://localhost/edushare
   - Vous devriez voir la page d'accueil d'EduShare

2. **Tester la connexion**
   - Utiliser le compte administrateur par défaut:
     - Email: `admin@edushare.dz`
     - Mot de passe: `admin123`

3. **Créer un compte de test**
   - Cliquer sur "S'inscrire"
   - Créer un compte étudiant ou enseignant
   - Tester les fonctionnalités

---

## Vérification de l'Installation

### Tests à effectuer

1. **✓ Page d'accueil**
   - http://localhost/edushare
   - Vérifier que la page s'affiche correctement

2. **✓ Connexion**
   - Se connecter avec le compte admin
   - Vérifier l'accès au tableau de bord

3. **✓ Inscription**
   - Créer un nouveau compte
   - Vérifier la création dans phpMyAdmin

4. **✓ Upload de ressource** (pour enseignant)
   - Se connecter comme enseignant
   - Essayer de publier une ressource
   - Vérifier que le fichier est uploadé

5. **✓ Téléchargement** (pour étudiant)
   - Se connecter comme étudiant
   - Chercher une ressource
   - Télécharger une ressource

---

## Résolution des Problèmes Courants

### Problème: "Page introuvable" (404)

**Solutions:**
1. Vérifier que XAMPP Apache est démarré
2. Vérifier le chemin: http://localhost/edushare (pas edushare/)
3. Vérifier que les fichiers sont dans `C:\xampp\htdocs\edushare\`

### Problème: "Erreur de connexion à la base de données"

**Solutions:**
1. Vérifier que MySQL est démarré dans XAMPP
2. Vérifier les identifiants dans `config/database.php`
3. Vérifier que la base `edushare` existe dans phpMyAdmin
4. Vérifier que les tables sont créées

### Problème: "Impossible d'uploader des fichiers"

**Solutions:**
1. Vérifier que le dossier `uploads/` existe
2. Sous Windows, vérifier les permissions du dossier
3. Vérifier les paramètres PHP:
   - Dans `C:\xampp\php\php.ini`
   - `upload_max_filesize = 50M`
   - `post_max_size = 50M`
   - Redémarrer Apache après modification

### Problème: "Les images ne s'affichent pas"

**Solutions:**
1. Vérifier le chemin des images dans le code
2. Vérifier que le dossier `assets/` est présent
3. Vider le cache du navigateur (Ctrl + F5)

### Problème: "Page blanche"

**Solutions:**
1. Activer l'affichage des erreurs PHP:
   - Ouvrir `C:\xampp\php\php.ini`
   - Chercher `display_errors`
   - Mettre: `display_errors = On`
   - Redémarrer Apache
2. Vérifier les logs d'erreur Apache dans `C:\xampp\apache\logs\error.log`

---

## Configuration Avancée

### Changer le port Apache (si 80 est occupé)

1. Ouvrir `C:\xampp\apache\conf\httpd.conf`
2. Chercher `Listen 80`
3. Remplacer par `Listen 8080` (ou autre port libre)
4. Redémarrer Apache
5. Accéder via: http://localhost:8080/edushare

### Activer le mode production

1. Dans `config/config.php`, commenter la ligne:
   ```php
   // ini_set('display_errors', 1);
   ```

2. Dans `.htaccess`, vérifier:
   ```apache
   php_flag display_errors Off
   php_flag log_errors On
   ```

### Sauvegarder la base de données

1. Dans phpMyAdmin, sélectionner `edushare`
2. Cliquer sur "Exporter"
3. Choisir "Rapide" et format "SQL"
4. Cliquer sur "Exécuter"
5. Sauvegarder le fichier généré

---

## Support

Pour toute question ou problème:
- Consulter le fichier `README.md`
- Vérifier les logs dans `C:\xampp\apache\logs\`
- Contacter: contact@edushare.dz

---

**Date:** 2024-2025
**Auteurs:** NEHARI Mohamed & NAIMI Ikbal Salah Eddine
**Université:** Djillali Liabès - Sidi Bel Abbès

