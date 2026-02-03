# EduShare - Plateforme de Partage de Ressources Éducatives

## Description

EduShare est une plateforme web collaborative destinée à la communauté éducative algérienne. Elle permet aux enseignants et étudiants de partager, découvrir et évaluer des ressources pédagogiques.

### Projet de Licence en Informatique
- **Université:** Université Djillali Liabès de Sidi Bel Abbès
- **Spécialité:** Ingénierie des Systèmes d'Information et du Logiciel
- **Étudiants:** NEHARI Mohamed & NAIMI Ikbal Salah Eddine
- **Encadrante:** Mme Bennaoum

## Fonctionnalités

### Pour les Visiteurs
- Consultation des ressources publiques
- Inscription (étudiant/enseignant)
- Navigation par catégories

### Pour les Étudiants
- Recherche et filtrage avancé de ressources
- Téléchargement de ressources
- Création de collections personnelles
- Ajout de favoris
- Évaluation et commentaire des ressources

### Pour les Enseignants
- Publication de ressources pédagogiques
- Gestion des ressources publiées
- Création de collections thématiques
- Consultation des statistiques d'utilisation
- Interaction avec la communauté étudiante

### Pour les Administrateurs
- Validation des ressources
- Gestion des utilisateurs
- Gestion des catégories et matières
- Modération des contenus
- Statistiques globales de la plateforme

## Technologies Utilisées

### Langages
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP 7.4+
- **Base de données:** MySQL 5.7+

### Frameworks & Bibliothèques
- Bootstrap 5.3 - Framework CSS responsive
- Font Awesome 6.4 - Icônes
- jQuery 3.7 - Manipulation DOM

### Outils de Développement
- XAMPP - Environnement de développement local
- Visual Studio Code - Éditeur de code
- phpMyAdmin - Administration de la base de données
- Visual Paradigm - Modélisation UML

## Installation

### Prérequis
- XAMPP (ou WAMP/LAMP)
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Navigateur web moderne

### Étapes d'installation

1. **Cloner ou télécharger le projet**
   ```bash
   cd C:\xampp\htdocs
   git clone [url-du-projet] edushare
   ```

2. **Créer la base de données**
   - Ouvrir phpMyAdmin (http://localhost/phpmyadmin)
   - Créer une nouvelle base de données nommée `edushare`
   - Importer le fichier `database/edushare.sql`

3. **Configurer la connexion à la base de données**
   - Ouvrir le fichier `config/database.php`
   - Modifier les paramètres si nécessaire :
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'edushare');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

4. **Créer les dossiers d'uploads**
   ```bash
   mkdir uploads
   mkdir uploads/avatars
   chmod 777 uploads
   chmod 777 uploads/avatars
   ```

5. **Accéder à l'application**
   - Ouvrir votre navigateur
   - Aller sur http://localhost/edushare

## Comptes par défaut

### Administrateur
- **Email:** admin@edushare.dz
- **Mot de passe:** admin123

## Structure du projet

```
edushare/
├── admin/              # Espace administrateur
├── assets/             # Ressources statiques (CSS, JS, images)
│   ├── css/
│   ├── js/
│   └── images/
├── config/             # Fichiers de configuration
├── database/           # Script SQL
├── enseignant/         # Espace enseignant
├── etudiant/           # Espace étudiant
├── includes/           # Fichiers inclus (header, footer)
├── uploads/            # Fichiers uploadés
│   └── avatars/
├── index.php           # Page d'accueil
├── connexion.php       # Page de connexion
├── inscription.php     # Page d'inscription
├── ressources.php      # Liste des ressources
├── ressource-detail.php # Détails d'une ressource
└── README.md
```

## Base de données

### Tables principales
- `utilisateur` - Informations des utilisateurs
- `ressource` - Ressources pédagogiques
- `categorie` - Catégories de ressources
- `matiere` - Matières académiques
- `evaluation` - Notes et commentaires
- `telechargement` - Historique des téléchargements
- `collection` - Collections de ressources
- `favori` - Ressources favorites
- `notification` - Notifications utilisateurs

## Sécurité

- Mots de passe hashés avec bcrypt
- Protection contre les injections SQL (requêtes préparées)
- Validation des données côté serveur
- Gestion des sessions sécurisée
- Upload de fichiers contrôlé

## Licence

Ce projet est développé dans le cadre d'un projet de fin d'études en Licence Informatique à l'Université Djillali Liabès de Sidi Bel Abbès.

## Contact

Pour toute question ou suggestion concernant ce projet, veuillez contacter :
- Email: contact@edushare.dz

## Remerciements

Nous tenons à remercier :
- **Mme Bennaoum** - Notre encadrante pour son soutien et ses conseils
- L'équipe pédagogique du département d'informatique
- Tous les testeurs qui ont contribué à l'amélioration de la plateforme

---

**Année académique:** 2024-2025
**Université Djillali Liabès** - Sidi Bel Abbès, Algérie

