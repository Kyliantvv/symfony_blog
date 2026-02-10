# Blog Kylian

Blog développé avec **Symfony 8.0**, **PHP 8.4** et **PostgreSQL 16**.

## Prérequis

- PHP >= 8.4
- Composer
- Docker & Docker Compose
- Symfony CLI (optionnel, recommandé)

## Installation

```bash
# 1. Cloner le projet
git clone <url-du-repo>
cd blog_kylian

# 2. Installer les dépendances PHP
composer install

# 3. Démarrer les services Docker (PostgreSQL)
docker compose up -d

# 4. Créer la base de données et exécuter les migrations
php bin/console doctrine:migrations:migrate

# 5. Charger les données de démonstration (fixtures)
php bin/console doctrine:fixtures:load

# 6. Lancer le serveur de développement
symfony serve
# ou sans le CLI Symfony :
php -S 127.0.0.1:8000 -t public
```

Le site est accessible sur **http://127.0.0.1:8000**

## Comptes utilisateurs

### Administrateur

| Username | Email            | Mot de passe | Rôle         |
|----------|------------------|--------------|--------------|
| admin    | admin@blog.com   | admin123     | ROLE_ADMIN   |

### Utilisateurs

| Username | Email            | Mot de passe | Rôle         |
|----------|------------------|--------------|--------------|
| user1    | user1@blog.com   | password     | ROLE_USER    |
| user2    | user2@blog.com   | password     | ROLE_USER    |
| user3    | user3@blog.com   | password     | ROLE_USER    |

> La connexion se fait avec l'**email** comme identifiant.

## Fonctionnalités

- Page d'accueil avec liste des articles publiés
- Consultation des articles par catégorie
- Système de commentaires (avec modération)
- Création d'articles (utilisateurs connectés)
- Panel d'administration (réservé aux admins, `/admin`)
- Authentification (inscription / connexion / déconnexion)

## Catégories

| Catégorie     | Description                                          |
|---------------|------------------------------------------------------|
| Technologie   | Articles sur la technologie et le développement web  |
| Voyage        | Articles sur les voyages et les destinations         |
| Cuisine       | Articles sur la cuisine et les recettes              |
| Mode de vie   | Articles sur le mode de vie et le bien-être          |

## Structure du projet

```
src/
├── Controller/        # Contrôleurs (Home, Post, Comment, Security, Admin)
├── Entity/            # Entités Doctrine (User, Post, Comment, Category)
├── Repository/        # Repositories Doctrine
├── Form/              # Formulaires Symfony
├── Security/          # Authentification personnalisée
├── DataFixtures/      # Données de démonstration
templates/             # Vues Twig
assets/                # CSS, JS (Stimulus/Turbo)
migrations/            # Migrations Doctrine
config/                # Configuration Symfony
```

## Infrastructure

| Service       | Port  | Description                     |
|---------------|-------|---------------------------------|
| Symfony       | 8000  | Application web                 |
| PostgreSQL    | 5432  | Base de données                 |

### Connexion à la base de données

```
Host:     127.0.0.1
Port:     5432
Database: app
User:     app
Password: !ChangeMe!
```

## Commandes utiles

```bash
# Vider le cache
php bin/console cache:clear

# Générer une migration après modification d'entité
php bin/console doctrine:migrations:diff

# Lancer les tests
php bin/phpunit
```

## Stack technique

- **Backend** : Symfony 8.0, PHP 8.4, Doctrine ORM
- **Base de données** : PostgreSQL 16
- **Frontend** : Twig, Stimulus, Turbo, Asset Mapper (pas de build step)
- **Conteneurisation** : Docker Compose
