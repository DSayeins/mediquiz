# MediQuiZz

## 📌 Description

Quiz Management System est une application backend conçue pour la création et la gestion de quiz interactifs.  
Elle permet d’organiser des questionnaires par **thème** (sport, culture générale, informatique, etc.) et par **niveau** (facile, moyen, difficile), avec des questions à choix multiples et un système de correction automatique.

Le projet est pensé pour être **simple à intégrer** dans des applications web ou mobiles (Flutter, Vue.js, React) via une structure de données JSON claire et cohérente.

---

## 🎯 Objectifs du projet

- Centraliser la gestion des quiz
- Proposer des quiz adaptés au niveau des utilisateurs
- Automatiser le calcul des scores
- Faciliter l’extension vers des fonctionnalités avancées

---

## ⚙️ Fonctionnalités

- Création de quiz par thème et niveau
- Gestion des questions et des choix multiples
- Définition des bonnes réponses
- Calcul automatique du score
- Messages personnalisés de réussite et d’échec
- Structure prête pour une API REST
- Facilement extensible (authentification, statistiques, classement)

---

## 🧱 Structure des données

Un quiz contient :
- un titre
- un score minimum de réussite
- un message de succès et d’échec
- une liste de questions

Chaque question contient :
- un intitulé
- plusieurs choix
- une seule bonne réponse identifiée par `is_answer`

---

## 🛠️ Stack Technique (exemple)

- Backend : **Laravel**
- Base de données : **MySQL / SQLite**
- API : **REST**
- Format d’échange : **JSON**
- Frontend possible : **Flutter, Vue.js, React**

---

## 🚀 Installation (Laravel)

```bash
git clone https://github.com/username/quiz-management-system.git
cd quiz-management-system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
