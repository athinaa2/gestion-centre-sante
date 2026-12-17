<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# 🏥 Gestion Centre de Santé

## 📌 Présentation du projet

**Gestion Centre de Santé** est une application web développée avec le framework Laravel dans le cadre d'un projet réalisé en équipe.

L'objectif est de concevoir une plateforme permettant de faciliter la gestion et l'organisation des activités d'un centre de santé.

L'application a pour vocation de centraliser les informations et de simplifier les différentes opérations administratives et médicales.

## 🎯 Objectifs

- Développer une application web structurée et facile à utiliser.
- Faciliter la gestion des informations du centre de santé.
- Centraliser les données dans une base de données.
- Organiser le travail collaboratif à l'aide de Git et GitHub.
- Mettre en pratique les concepts du développement web avec Laravel.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP | Langage de programmation côté serveur |
| Laravel 13 | Framework backend |
| MySQL | Gestion de la base de données (à configurer) |
| HTML5 | Structure des pages |
| CSS3 | Mise en forme |
| JavaScript | Interactivité |
| Git | Gestion des versions |
| GitHub | Collaboration et partage du code |
| Composer | Gestion des dépendances PHP |
| Node.js / npm | Gestion des dépendances frontend |

## 📂 Structure du projet

```text
gestion-centre-sante/
│
├── app/                 # Logique principale de l'application
├── bootstrap/           # Initialisation de Laravel
├── config/              # Fichiers de configuration
├── database/            # Migrations et seeders
├── public/              # Point d'entrée de l'application
├── resources/           # Vues, CSS et JavaScript
├── routes/              # Définition des routes
├── storage/             # Fichiers générés et journaux
├── tests/               # Tests de l'application
├── vendor/              # Dépendances PHP
│
├── .env.example         # Exemple de configuration
├── artisan              # Interface de commandes Laravel
├── composer.json        # Dépendances PHP
├── package.json         # Dépendances frontend
└── README.md            # Documentation du projet
```

## ⚙️ Installation et configuration

### 1. Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- PHP 8.3 ou supérieur
- Composer
- Git
- Node.js et npm
- XAMPP (pour MySQL et phpMyAdmin)

### 2. Cloner le repository

Ouvrez un terminal (PowerShell ou terminal VS Code) et exécutez :

```bash
git clone https://github.com/USERNAME/gestion-centre-sante.git
```

Remplacez `USERNAME` par le nom d'utilisateur GitHub du propriétaire du repository.

### 3. Accéder au dossier du projet

```bash
cd gestion-centre-sante
```

### 4. Installer les dépendances PHP

```bash
composer install
```

### 5. Installer les dépendances frontend

```bash
npm install
```

### 6. Configurer le fichier d'environnement

Créer une copie du fichier `.env.example` :

**Sur Windows PowerShell :**

```powershell
Copy-Item .env.example .env
```

**Sur Linux / macOS :**

```bash
cp .env.example .env
```

### 7. Générer la clé de l'application

```bash
php artisan key:generate
```

### 8. Configurer la base de données

Démarrez MySQL depuis XAMPP et créez une base de données nommée :

```text
gestion_centre_sante
```

Dans le fichier `.env`, configurez les paramètres suivants :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_centre_sante
DB_USERNAME=root
DB_PASSWORD=
```

Chaque membre doit configurer sa propre base de données locale.

### 9. Exécuter les migrations

```bash
php artisan migrate
```

Cette commande permet de créer les tables nécessaires dans la base de données.

### 10. Lancer le projet

Dans un premier terminal :

```bash
php artisan serve
```

Dans un deuxième terminal :

```bash
npm run dev
```

Ouvrez ensuite votre navigateur à l'adresse :

http://127.0.0.1:8000

## 🤝 Travail collaboratif avec Git

Pour travailler en équipe, chaque membre doit récupérer les dernières modifications avant de commencer :

```bash
git pull origin main
```

Après avoir effectué des modifications :

**1. Vérifier les fichiers modifiés**

```bash
git status
```

**2. Ajouter les modifications**

```bash
git add .
```

**3. Créer un commit**

```bash
git commit -m "Description des modifications"
```

**4. Envoyer les modifications sur GitHub**

```bash
git push origin main
```

### ⚠️ Règles importantes

- Ne jamais envoyer le fichier `.env` sur GitHub.
- Toujours exécuter `git pull origin main` avant de commencer à travailler.
- Utiliser des messages de commit clairs et descriptifs.
- Ne pas modifier directement le travail d'un autre membre sans coordination.
- Communiquer avec l'équipe avant de fusionner des modifications importantes.

## 👥 Équipe du projet

Projet réalisé dans le cadre d'un travail universitaire collaboratif.

Chaque membre participe à la conception, au développement et à l'amélioration de l'application.

---

**Gestion Centre de Santé**  
*Une solution numérique pour faciliter la gestion d'un centre de santé.*
