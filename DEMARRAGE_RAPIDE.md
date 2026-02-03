# 🚀 Démarrage Rapide - EduShare

## ⚡ Installation en 5 minutes

### 1️⃣ Prérequis
- ✅ XAMPP installé sur votre PC
- ✅ Apache et MySQL démarrés dans XAMPP

### 2️⃣ Installation

```
1. Copier le dossier "edushare" dans C:\xampp\htdocs\

2. Ouvrir phpMyAdmin: http://localhost/phpmyadmin

3. Créer une base de données nommée "edushare"

4. Importer le fichier: database\edushare.sql

5. Ouvrir dans le navigateur: http://localhost/edushare
```

### 3️⃣ Connexion

**Compte Administrateur par défaut:**
- Email: `admin@edushare.dz`
- Mot de passe: `admin123`

---

## 📁 Structure du Projet

```
edushare/
├── 📄 index.php              # Page d'accueil
├── 📄 connexion.php          # Page de connexion
├── 📄 inscription.php        # Page d'inscription
├── 📄 ressources.php         # Liste des ressources
├── 📄 ressource-detail.php   # Détails d'une ressource
├── 📄 telecharger.php        # Téléchargement de ressources
├── 📄 profil.php             # Profil utilisateur
│
├── 📁 admin/                 # Espace Administrateur
│   ├── dashboard.php         # Tableau de bord admin
│   ├── validation-ressources.php  # Validation
│   ├── gestion-utilisateurs.php   # Gestion utilisateurs
│   └── traiter-ressource.php      # Traitement ressources
│
├── 📁 enseignant/            # Espace Enseignant
│   ├── dashboard.php         # Tableau de bord enseignant
│   ├── publier-ressource.php # Publication de ressources
│   └── mes-ressources.php    # Liste des ressources
│
├── 📁 etudiant/              # Espace Étudiant
│   ├── dashboard.php         # Tableau de bord étudiant
│   ├── recherche.php         # Recherche avancée
│   ├── mes-favoris.php       # Favoris
│   └── mes-collections.php   # Collections
│
├── 📁 config/                # Configuration
│   ├── config.php            # Configuration générale
│   └── database.php          # Connexion BDD
│
├── 📁 database/              # Base de données
│   └── edushare.sql          # Structure et données
│
├── 📁 assets/                # Ressources statiques
│   ├── css/style.css         # Styles personnalisés
│   └── js/main.js            # JavaScript
│
├── 📁 includes/              # Fichiers inclus
│   ├── header.php            # En-tête
│   └── footer.php            # Pied de page
│
└── 📁 uploads/               # Fichiers uploadés
    └── avatars/              # Photos de profil
```

---

## 🎯 Fonctionnalités Principales

### Pour les Visiteurs
- 👀 Consulter les ressources publiques
- 📝 S'inscrire comme Étudiant ou Enseignant
- 🔍 Explorer par catégories

### Pour les Étudiants
- 📚 Rechercher et télécharger des ressources
- ⭐ Évaluer et commenter
- ❤️ Ajouter aux favoris
- 📁 Créer des collections personnelles
- 📊 Suivre l'historique de téléchargements

### Pour les Enseignants
- ➕ Publier des ressources (cours, TD, TP, examens)
- 📝 Gérer leurs ressources
- 📁 Créer des collections thématiques
- 📈 Consulter les statistiques
- 💬 Interagir avec les étudiants

### Pour les Administrateurs
- ✅ Valider les ressources publiées
- 👥 Gérer les utilisateurs
- 📂 Gérer les catégories et matières
- 🔍 Modérer les contenus
- 📊 Consulter les statistiques globales

---

## 🔐 Comptes de Test

### Administrateur
- **Email:** admin@edushare.dz
- **Mot de passe:** admin123
- **Accès:** Gestion complète de la plateforme

### Créer vos propres comptes
1. Aller sur http://localhost/edushare/inscription.php
2. Choisir le type de compte (Étudiant ou Enseignant)
3. Remplir le formulaire
4. Se connecter

---

## 📝 Utilisation

### Pour publier une ressource (Enseignant)

1. Se connecter comme enseignant
2. Aller dans "Publier une ressource"
3. Remplir les informations:
   - Titre, description
   - Type (cours, exercice, examen, etc.)
   - Matière et niveau
   - Uploader le fichier (PDF, DOC, PPT, etc.)
4. Cliquer sur "Publier"
5. Attendre la validation par un admin

### Pour télécharger une ressource (Étudiant)

1. Se connecter comme étudiant
2. Rechercher une ressource
3. Cliquer sur la ressource
4. Cliquer sur "Télécharger"
5. Optionnel: Laisser une évaluation

### Pour valider des ressources (Admin)

1. Se connecter comme admin
2. Aller dans "Valider ressources"
3. Voir la liste des ressources en attente
4. Approuver ✅ ou Rejeter ❌

---

## 🎨 Technologies Utilisées

- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend:** PHP 7.4+
- **Base de données:** MySQL 5.7+
- **Serveur:** Apache (XAMPP)
- **Icônes:** Font Awesome 6.4
- **Bibliothèques:** jQuery 3.7

---

## 🛠️ Configuration

### Taille maximale des fichiers
Dans `config/config.php`:
```php
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50 MB
```

### Types de fichiers autorisés
```php
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'rar']);
```

### Modifier les paramètres de la base de données
Dans `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'edushare');
define('DB_USER', 'root');
define('DB_PASS', '');
```

---

## ❓ Problèmes Courants

### La page ne s'affiche pas
- ✅ Vérifier qu'Apache est démarré
- ✅ Vérifier l'URL: http://localhost/edushare

### Erreur de connexion à la base de données
- ✅ Vérifier que MySQL est démarré
- ✅ Vérifier que la base "edushare" existe
- ✅ Vérifier les identifiants dans config/database.php

### Impossible d'uploader des fichiers
- ✅ Vérifier que le dossier uploads/ existe
- ✅ Vérifier les permissions du dossier
- ✅ Vérifier upload_max_filesize dans php.ini

---

## 📞 Support

### Documentation
- 📖 README.md - Documentation complète
- 🚀 INSTALLATION.md - Guide d'installation détaillé
- ⚡ DEMARRAGE_RAPIDE.md - Ce fichier

### Contact
- 📧 Email: contact@edushare.dz

---

## 📌 Checklist de Démarrage

- [ ] XAMPP installé et démarré
- [ ] Base de données "edushare" créée
- [ ] Fichier edushare.sql importé
- [ ] Dossier edushare dans htdocs
- [ ] Page d'accueil accessible (http://localhost/edushare)
- [ ] Connexion admin testée
- [ ] Création d'un compte étudiant testée
- [ ] Création d'un compte enseignant testée
- [ ] Publication d'une ressource testée
- [ ] Téléchargement d'une ressource testé

---

## 🎓 Projet Universitaire

**Université:** Djillali Liabès de Sidi Bel Abbès
**Département:** Informatique
**Spécialité:** Ingénierie des Systèmes d'Information et du Logiciel
**Niveau:** Licence

**Étudiants:**
- NEHARI Mohamed
- NAIMI Ikbal Salah Eddine

**Encadrante:** Mme Bennaoum

**Année académique:** 2024-2025

---

## 📄 Licence

Projet développé dans le cadre d'un mémoire de licence.
© 2024-2025 - Tous droits réservés.

---

**Bon démarrage avec EduShare! 🚀📚**

