# 🗳️ Vote UIYA - Élection du Président des Étudiants

Site web de vote en ligne pour élire le Président des étudiants de **UIYA**.
Chaque étudiant vote une seule fois avec son matricule, pour son candidat préféré.
Les résultats s'affichent en direct.

---

## 👥 Membres du Groupe

### 1. OKA CALEB - Lead / Chef de Projet - HTML
**Rôle :** Chef d'équipe, structure du site, coordination et fusion finale.
- Crée le dépôt GitHub et la structure du projet
- Écrit la structure HTML : `index.html` (formulaire, candidats, résultats)
- Rédige le `README.md`
- Valide et fusionne (Merge) toutes les Pull Requests
- Crée les fichiers CI et l'image Docker finale
- **Branche :** `main` / `feature/html-structure`
- **Fichiers :** `index.html`, `README.md`, `Dockerfile`

### 2. DOUMBIA MAKEMIN - Développeuse Frontend - CSS
**Rôle :** Design et apparence du site.
- Écrit tout le design dans `css/style.css`
- Couleurs UIYA, cartes des candidats, boutons, header
- Rend le site beau sur téléphone et ordinateur (Responsive)
- **Branche :** `feature/css-design`
- **Fichier :** `css/style.css`
- **Interdit :** Ne touche pas à `index.html`, `js/`, `php/`

### 3. KARAMOKO AICHA - Développeuse Frontend - JavaScript
**Rôle :** Interactivité et vérification du vote.
- Écrit la logique dans `js/vote.js`
- Vérifie que le formulaire est bien rempli (nom, matricule, candidat)
- Empêche le double-vote côté navigateur
- Envoie le vote au PHP et affiche les résultats en direct
- **Branche :** `feature/js-vote`
- **Fichier :** `js/vote.js`
- **Interdit :** Ne touche pas à `index.html`, `css/`, `php/`

### 4. EZECHIEL - Développeur Backend - PHP
**Rôle :** Base de données et sécurité du vote.
- Écrit la connexion BDD dans `php/db.php`
- Enregistre les votes dans `php/vote.php`
- Bloque le double-vote côté serveur (un matricule = un seul vote)
- Calcule les résultats dans `php/resultats.php`
- **Branche :** `feature/php-backend`
- **Fichiers :** `php/db.php`, `php/vote.php`, `php/resultats.php`
- **Interdit :** Ne touche pas à `index.html`, `css/`, `js/`

---

## 📏 Règles Git du Groupe

- Personne ne pousse directement sur `main`
- Chaque membre travaille uniquement sur sa branche `feature/...`
- Chaque membre fait maximum **10 commits** et maximum **5 Pull Requests**
- C'est OKA CALEB (Lead) qui valide et fusionne les Pull Requests
- Si la CI est rouge ❌, la Pull Request est refusée

---

## 🛠️ Technologies Utilisées

- **HTML** : Structure de la page - OKA CALEB
- **CSS** : Design - DOUMBIA MAKEMIN
- **JavaScript** : Interactivité - KARAMOKO AICHA
- **PHP + SQLite** : Backend et base de données - EZECHIEL
- **GitHub Actions** : CI pour vérifier chaque push et build sur `main`
- **Docker** : Pour partager le projet au professeur

---

## 📁 Structure du Projet
