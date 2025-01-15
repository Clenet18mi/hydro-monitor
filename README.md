# Hydro-Monitor

Dashboard IoT pour la visualisation et le monitoring de données de capteurs d'eau.

## 🚀 Démarrage Rapide (Docker)

```bash
# Démarrer tous les services
docker-compose up -d

# Initialiser la base de données (première fois seulement)
docker-compose exec app php bin/console doctrine:migrations:migrate --no-interaction

# Accéder à l'application
# http://localhost:8001
```

## 📋 Prérequis

- Docker & Docker Compose

## 🔧 Commandes Utiles

```bash
# Voir les logs
docker-compose logs -f app

# Arrêter les services
docker-compose down

# Redémarrer
docker-compose restart

# Accéder au shell du conteneur
docker-compose exec app bash
```

## 📦 Technologies

- Symfony 6
- PHP 8.2
- PostgreSQL 15
- Chart.js
- Doctrine ORM

## 🌐 Ports

- Application : http://localhost:8001
- PostgreSQL : localhost:5434

## 📊 Features

- Visualisation de données de capteurs en temps réel
- Alertes de fuite par mail
- Gestion multi-utilisateurs
- Dashboard avec graphiques
