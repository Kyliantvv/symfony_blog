# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Symfony 8.0 blog application (PHP >=8.4) with PostgreSQL 16, Stimulus/Turbo frontend, and Asset Mapper (no webpack/vite build step). Currently a fresh skeleton — controllers, entities, and repositories are empty.

## Common Commands

```bash
# Start Docker services (PostgreSQL + Mailpit)
docker compose up -d

# Run tests
php bin/phpunit

# Symfony console
php bin/console

# Clear cache
php bin/console cache:clear

# Database migrations
php bin/console doctrine:migrations:migrate
php bin/console doctrine:migrations:diff    # Generate migration from entity changes
php bin/console make:migration              # Create blank migration

# Code generation (MakerBundle)
php bin/console make:controller
php bin/console make:entity
php bin/console make:form

# Asset management (no build step — uses importmap)
php bin/console importmap:install
```

## Architecture

- **Symfony MVC** with `MicroKernelTrait` — config lives in `config/`, routing uses PHP attributes on controllers
- **Service container**: autowiring + autoconfiguration enabled for all classes in `src/`
- **Doctrine ORM**: entities in `src/Entity/`, repositories in `src/Repository/`, migrations in `migrations/`
- **Templates**: Twig in `templates/`, base layout is `base.html.twig`
- **Frontend**: Stimulus controllers in `assets/controllers/`, styles in `assets/styles/`, entry point `assets/app.js`
- **Async messaging**: Symfony Messenger with Doctrine transport — mailer and notifier messages routed async
- **Security**: currently in-memory provider only, CSRF protection enabled with stateless tokens

## Infrastructure

- **Docker Compose**: PostgreSQL 16 on port 5432, Mailpit on ports 1025 (SMTP) / 8025 (Web UI)
- **Database URL**: `postgresql://app:!ChangeMe!@127.0.0.1:5432/app` (configured in `.env`)
- **Environment files**: `.env` (defaults), `.env.local` (local overrides, gitignored), `.env.test` (test overrides)
