<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# 🏥 Gestion Centre de Santé

## 📌 Présentation du projet

**Gestion Centre de Santé** est une application Web développée avec Laravel, PHP et MySQL dans le cadre d'un projet universitaire réalisé en équipe.

Elle a pour objectif de faciliter la gestion des activités d'un centre de santé à travers une plateforme sécurisée permettant la gestion des patients, des médecins, des infirmiers, des rendez-vous et des dossiers médicaux.

L'application prend en charge cinq profils utilisateurs : Visiteur, Patient, Infirmier, Médecin et Administrateur.

## 🎯 Objectifs du projet

- Concevoir et gérer une base de données relationnelle.
- Faciliter la prise et la gestion des rendez-vous.
- Assurer le suivi des patients et de leurs dossiers médicaux.
- Mettre en place un système de rôles et de permissions.
- Développer des tableaux de bord et des statistiques.
- Garantir la sécurité et la traçabilité des données.
- Respecter les exigences OWASP ASVS 5.0.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP | Langage backend |
| Laravel 13 | Framework backend |
| MySQL | Base de données |
| HTML5 | Structure des pages |
| CSS3 | Design personnalisé |
| JavaScript | Interactivité |
| Git | Gestion des versions |
| GitHub | Travail collaboratif |
| Composer | Gestion des dépendances PHP |
| Node.js / npm | Gestion des dépendances frontend |

**Important :** Bootstrap, Tailwind CSS et jQuery ne sont pas utilisés. Le CSS et le JavaScript sont développés manuellement conformément au cahier des charges.

## 📂 Structure du projet

```text
gestion-centre-sante/
│
├── app/
│   ├── Models/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Policies/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│
├── routes/
├── storage/
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## ⚙️ Installation du projet

### 1. Prérequis

Installer les outils suivants :

- PHP 8.3 ou supérieur
- Composer
- MySQL
- XAMPP
- Node.js et npm
- Git

### 2. Cloner le repository

Ouvrir un terminal et exécuter :

```bash
git clone https://github.com/USERNAME/gestion-centre-sante.git
```

Remplacer `USERNAME` par le nom d'utilisateur GitHub du propriétaire du projet.

### 3. Accéder au dossier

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

### 6. Créer le fichier .env

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Sous Linux/macOS :

```bash
cp .env.example .env
```

### 7. Générer la clé Laravel

```bash
php artisan key:generate
```

### 8. Créer la base de données

Démarrer MySQL depuis XAMPP.

Ouvrir phpMyAdmin :

```text
http://localhost/phpmyadmin
```

Créer une base de données nommée :

```text
gestion_centre_sante
```

### 9. Configurer MySQL dans .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_centre_sante
DB_USERNAME=root
DB_PASSWORD=
```

Chaque membre doit utiliser sa propre base de données locale.

### 10. Exécuter les migrations

```bash
php artisan migrate
```

Cette commande crée les tables définies dans les migrations Laravel.

### 11. Lancer l'application

Terminal 1 :

```bash
php artisan serve
```

Terminal 2 :

```bash
npm run dev
```

Accéder à :

http://127.0.0.1:8000

---

# 🤝 Guide de travail en équipe avec Git et GitHub

Pour éviter les conflits et faciliter la collaboration, tous les membres doivent respecter les étapes suivantes.

## 1. Récupérer les dernières modifications

Avant de commencer à travailler, ouvrir le terminal dans le dossier du projet et exécuter :

```bash
git switch main
git pull origin main
```

Cela permet de récupérer la dernière version du projet.

## 2. Créer une branche personnelle

Chaque membre doit créer une branche pour sa fonctionnalité.

Exemple :

```bash
git switch -c feature/gestion-patients
```

Autres exemples :

```text
feature/authentification
feature/gestion-medecins
feature/gestion-infirmiers
feature/gestion-rendez-vous
feature/dossiers-medicaux
feature/notifications
feature/dashboard
```

Ne pas travailler directement sur la branche `main`.

## 3. Travailler sur ses fichiers

Chaque membre développe uniquement les fonctionnalités qui lui sont attribuées.

Exemple :

Un membre chargé de la gestion des patients peut travailler sur :

- `app/Models/Patient.php`
- `app/Http/Controllers/PatientController.php`
- `resources/views/patients/`
- Les migrations relatives aux patients.

Il doit prévenir les autres membres avant de modifier un fichier partagé comme `routes/web.php`.

## 4. Vérifier les modifications

Après avoir terminé un fichier ou une fonctionnalité :

```bash
git status
```

Pour voir les modifications :

```bash
git diff
```

Vérifier le fonctionnement du code avant de l'envoyer.

## 5. Ajouter les fichiers modifiés

```bash
git add .
```

Ou ajouter uniquement les fichiers concernés :

```bash
git add app/Models/Patient.php
```

## 6. Créer un commit

Chaque commit doit avoir un message clair qui décrit le travail effectué.

Exemples :

```bash
git commit -m "Create Patient model"
```

```bash
git commit -m "Add patient management controller"
```

```bash
git commit -m "Add patient views"
```

## 7. Envoyer les modifications sur GitHub

```bash
git push -u origin feature/gestion-patients
```

Pour les prochains envois sur la même branche :

```bash
git push
```

## 8. Créer une Pull Request

Après avoir envoyé les modifications :

1. Ouvrir le repository GitHub.
2. Accéder à Pull requests.
3. Cliquer sur New pull request.
4. Sélectionner la branche personnelle comme source.
5. Sélectionner `main` comme branche de destination.
6. Ajouter un titre et une description.
7. Créer la Pull Request.
8. Demander une vérification avant la fusion.

Une fois le code vérifié, la Pull Request peut être fusionnée dans `main`.

## 9. Récupérer les modifications des autres membres

Après la fusion d'une Pull Request, chaque membre doit récupérer les nouvelles modifications :

```bash
git switch main
git pull origin main
```

Pour mettre à jour sa branche personnelle avec les dernières modifications de `main` :

```bash
git switch feature/gestion-patients
git merge main
```

En cas de conflits, les résoudre avant de continuer.

---

# ⚠️ Règles importantes pour toute l'équipe

1. Ne jamais travailler directement sur `main`.
2. Toujours récupérer les dernières modifications avant de commencer.
3. Créer une branche pour chaque fonctionnalité.
4. Ne jamais envoyer le fichier `.env` sur GitHub.
5. Ne pas supprimer ou modifier les fichiers d'un autre membre sans coordination.
6. Prévenir l'équipe avant de modifier un fichier partagé.
7. Utiliser des commits clairs et descriptifs.
8. Tester son code avant de créer une Pull Request.
9. Ne jamais envoyer de vraies données médicales ou personnelles dans le repository.
10. Les modifications de la base de données doivent être partagées sous forme de migrations Laravel.

## 🗄️ Gestion de la base de données en équipe

Chaque membre possède sa propre base de données locale `gestion_centre_sante`.

Lorsqu'un membre crée une nouvelle table ou modifie la structure de la base de données, il doit créer une migration Laravel :

```bash
php artisan make:migration create_patients_table
```

Puis envoyer le fichier de migration sur GitHub.

Les autres membres récupèrent les modifications :

```bash
git pull origin main
```

Et exécutent :

```bash
php artisan migrate
```

Ainsi, tous les membres conservent une structure de base de données cohérente.

**Important :** Ne partagez jamais vos bases de données locales ou vos fichiers `.env` sur GitHub. Partagez les migrations et les seeders.

## 👥 Équipe du projet

Projet universitaire réalisé en équipe dans le cadre du développement d'une application de gestion d'un centre de santé.

---

**Gestion Centre de Santé**

*Une solution numérique pour une gestion organisée, sécurisée et efficace des activités d'un centre de santé.*
