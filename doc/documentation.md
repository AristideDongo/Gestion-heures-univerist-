# Documentation Complète : Système de Gestion des Heures Pédagogiques (UVCI)

## 📌 Présentation du Projet
Ce système est une solution de gestion institutionnelle destinée à l'UVCI pour superviser la charge d'enseignement. Il permet de centraliser la déclaration des activités par les enseignants, d'automatiser le calcul des vacations et de générer des rapports administratifs certifiés.

---

## 🚀 Guide de Démarrage Rapide

### Prérequis Techniques
*   **Environnement PHP** : Version 8.2+ (nécessaire pour les fonctionnalités Laravel 12).
*   **Serveur Web** : Apache ou Nginx.
*   **Gestionnaire de Base de Données** : MySQL 8.0+ ou MariaDB.
*   **Outils de Build** : Composer (PHP) et NPM (JS/CSS).

### Procédure d'Installation détaillée
1.  **Récupération des sources** : Extraire le projet dans votre répertoire web.
2.  **Installation des dépendances Backend** :
    ```bash
    composer install
    ```
3.  **Installation des dépendances Frontend** :
    ```bash
    npm install
    ```
4.  **Configuration de l'Environnement** :
    *   Renommer `.env.example` en `.env`.
    *   Générer la clé : `php artisan key:generate`.
    *   Configurer `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
5.  **Initialisation de la Base de Données** :
    ```bash
    php artisan migrate --seed
    ```
    *Le seeder crée par défaut un compte administrateur : `admin@uvci.edu.ci` / `password`.*
6.  **Compilation des Assets** :
    ```bash
    npm run dev  # Pour le développement
    # ou
    npm run build # Pour la production
    ```

---

## 🏗️ Architecture et Design

### Choix Technologiques
*   **Laravel 12** : Framework robuste offrant sécurité et scalabilité.
*   **Tailwind CSS** : Utilisation d'un design "Flat" et moderne, évitant les dégradés complexes pour une lisibilité maximale.
*   **Alpine.js** : Gestion de l'interactivité (onglets, modales, recherche en temps réel) sans la lourdeur d'un framework SPA.
*   **DomPDF** : Moteur de rendu pour les exports officiels.

### Sécurité et Accès
*   **Middleware `CheckRole`** : Protège chaque route en vérifiant les privilèges de l'utilisateur.
*   **Force Password Change** : Tout compte créé par un administrateur est marqué `must_change_password`. L'utilisateur est redirigé vers un formulaire dédié dès sa première connexion.
*   **Soft Deletes** : Les enseignants et activités supprimés ne sont pas effacés de la base de données (archivage logique) pour maintenir l'intégrité des données historiques.

---

## 🛠️ Description des Modules (Features)

### 1. Dashboard Intelligent
*   **Admin** : Vue globale sur les statistiques du système (nombre d'enseignants par grade, logs de connexion).
*   **Gestionnaire** : Indicateurs sur le volume total d'heures validées et le reste à payer.
*   **Enseignant** : Visualisation directe de ses propres statistiques et de l'état de ses déclarations.

### 2. Ingénierie Pédagogique
*   **Gestion des Cours** : Création des unités d'enseignement.
*   **Séquences & Ressources** : Chaque cours est découpé en séquences (chapitres) contenant des ressources (CM, TD, TP, Examens). Cela permet une précision extrême dans la déclaration des heures.

### 3. Gestion Dynamique des Grades et Taux
*   Contrairement aux systèmes rigides, celui-ci permet de saisir des **grades personnalisés** (ex: "Professeur Titulaire", "Stagiaire").
*   Les **taux horaires** sont historisés : vous pouvez changer le taux d'un grade pour l'année 2026 sans impacter les calculs des années précédentes.

### 4. Workflow de Déclaration (Le Flux de Travail)
1.  **Saisie** : L'enseignant remplit un formulaire simple (date, durée, type de ressource).
2.  **État "Draft"** : L'activité est enregistrée mais n'est pas encore comptabilisée.
3.  **Validation** : Un Secrétaire, Directeur ou Comptable examine l'activité. Il peut la valider (devient verte) ou la supprimer si elle est incorrecte.
4.  **Calcul du Seuil** : Le système vérifie si le cumul annuel dépasse le **Seuil Statutaire** (ex: 192h). Tout dépassement est automatiquement classé en **Heures Complémentaires**.

---

## 📄 Système de Reporting (Exports)

### Export PDF Individuel
Génère une fiche de vacation pour un enseignant spécifique contenant :
*   Le logo et le nom de l'université (configurables).
*   Le tableau détaillé de toutes les activités validées.
*   Le calcul final : Total Heures, Seuil, et Heures Complémentaires.
*   **Automatisation** : L'année académique affichée est toujours l'année "Active" définie dans les paramètres.

### Export Excel Global
Permet de générer un tableau récapitulatif de tous les enseignants pour le service de comptabilité (format `.xlsx`).

---

## ⚙️ Paramétrage du Système

Accessible uniquement aux administrateurs via l'icône de rouage :
*   **Années académiques** : Possibilité de créer, d'activer ou d'archiver une année. Une seule année peut être "Active" à la fois.
*   **Taux Horaires** : Configuration des tarifs par grade.
*   **Paramètres Généraux** : Modification du nom de l'université, du logo et du seuil d'heures complémentaires global.
*   **Gestion des Accès** : Création de comptes pour les nouveaux collaborateurs (Directeurs, Comptables, etc.).

---

## 💡 Astuces UI/UX Implémentées
*   **Loader Global** : Un overlay de chargement s'affiche lors de chaque changement de page ou soumission de formulaire pour éviter les doubles clics.
*   **Bouton Actualiser** : Présent sur toutes les pages pour rafraîchir rapidement les données en temps réel.
*   **Filtres de recherche** : Recherche instantanée dans les listes d'enseignants et de cours.
