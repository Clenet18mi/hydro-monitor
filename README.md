# Hydro-Monitor

Dashboard IoT pour la visualisation et le monitoring de données de capteurs d'eau.

## 🚀 Features

- ✅ Visualisation de données de capteurs en temps réel
- ✅ Alertes de fuite par mail avec seuils configurables
- ✅ Gestion multi-utilisateurs avec rôles
- ✅ Dashboard temps réel avec WebSockets
- ✅ Historique des données avec graphiques
- ✅ Export des données en CSV/PDF
- ✅ API REST complète

## 📋 Prérequis

- PHP 8.2+
- Composer
- MySQL 8.0+ ou PostgreSQL 14+
- Node.js & NPM

## 🔧 Installation

```bash
composer install
npm install
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

## 🏃 Démarrage

```bash
symfony server:start
```

Application disponible sur `http://localhost:8000`

## 📦 Technologies

- Symfony 6
- PHP 8.2+
- MySQL/PostgreSQL
- Chart.js
- WebSockets (Ratchet)
- SwiftMailer
