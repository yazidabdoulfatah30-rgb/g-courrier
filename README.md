# 📬 G-Courrier

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=flat&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/Statut-Fonctionnel-success)

Application web de gestion de courriers (entrants/sortants), développée en PHP et MySQL.

Projet réalisé dans le cadre de ma formation en informatique (L3), pour mettre en pratique le développement web back-end et la gestion de bases de données relationnelles.

## 🎯 Fonctionnalités

- Authentification sécurisée (connexion / déconnexion)
- Ajout, modification et suppression de courriers
- Tableau de bord avec statistiques (total, entrants, sortants, urgents)
- Liste complète des courriers avec recherche en temps réel
- Gestion des priorités avec indicateurs visuels colorés
- Isolation des données : chaque utilisateur ne voit que ses propres courriers

## 🛠️ Technologies utilisées

- **PHP** (procédural) avec PDO pour l'accès à la base de données
- **MySQL** pour le stockage des données
- **Bootstrap 5** pour l'interface utilisateur
- **JavaScript** pour les interactions côté client (recherche, confirmations)
- **HTML / CSS**

## 🔒 Sécurité

- Mots de passe hachés avec `password_hash()` / `password_verify()`
- Requêtes SQL préparées (protection contre les injections SQL)
- Protection CSRF sur les formulaires de modification
- Échappement systématique des sorties HTML (`htmlspecialchars()`) contre les failles XSS
- Régénération de l'identifiant de session à la connexion

## 📁 Structure du projet

```
g-courrier/
├── actions/        → Traitement des formulaires (connexion, ajout, suppression...)
├── assets/         → Fichiers CSS et JavaScript
├── config/         → Connexion à la base de données
├── includes/       → Header, footer et fonctions réutilisables
├── pages/          → Pages affichées à l'utilisateur
└── sql/            → Script de création de la base de données
```

## 🚀 Installation

1. Cloner le dépôt dans le dossier `htdocs` de XAMPP
2. Démarrer Apache et MySQL via XAMPP
3. Importer le fichier `sql/g_courrier.sql` dans phpMyAdmin
4. Accéder à `http://localhost/g-courrier/`

**Compte de test :**
- Email : `admin@monprojet.com`
- Mot de passe : `password`

> ⚠️ Ce compte est fourni uniquement à des fins de démonstration. Dans un contexte réel, ce mot de passe devrait être changé immédiatement après la première connexion.

## 📌 Pistes d'amélioration

- Système de rôles (admin / utilisateur) pour une vue globale des courriers
- Export des courriers en PDF ou Excel
- Pagination de la liste des courriers
- Tests automatisés (PHPUnit)

## 👤 Auteur

Abdoul Fatah — Étudiant en informatique (L3)
