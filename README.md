# Plateforme d'Événements - Laravel 12 + Filament

## Description

Cette plateforme permet d'ingérer, traiter et afficher des données d'événements provenant d'applications web. Elle est construite avec Laravel 12 et utilise Filament pour l'interface d'administration.

![[Capture d’écran 2025-08-06 à 12.03.33.png]]

![[Capture d’écran 2025-08-06 à 12.03.46.png]]
![[Capture d’écran 2025-08-06 à 12.13.07.png]]

![[Capture d’écran 2025-08-06 à 12.13.28.png]]
## Architecture

### Composants Principaux

1. **Backend Laravel 12** : API REST avec traitement asynchrone
2. **Base de données SQLite** : Stockage des événements et statistiques
3. **Redis** : Système de queues pour le traitement asynchrone
4. **Filament 3** : Interface d'administration
5. **Laravel Sanctum** : Authentification API

### Modèles de Données

#### Event

-   `id` : Identifiant unique
-   `type` : Type d'événement (string)
-   `payload` : Données de l'événement (JSON)
-   `event_timestamp` : Timestamp de l'événement
-   `created_at`, `updated_at` : Timestamps Laravel

#### AnalyticsSummary

-   `id` : Identifiant unique
-   `event_type` : Type d'événement
-   `daily_count` : Nombre d'événements par jour
-   `date` : Date de l'agrégation
-   `created_at`, `updated_at` : Timestamps Laravel

## Installation

### Prérequis

-   PHP 8.4+
-   Composer
-   Redis (optionnel, peut utiliser database)

### Étapes d'installation

1. **Cloner le projet**

```bash
git clone <repository>
cd event-platform
```

2. **Installer les dépendances**

```bash
composer install
```

3. **Configuration de l'environnement**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Configuration de la base de données**

```bash
# SQLite (par défaut)
touch database/database.sqlite

# Ou configurer MySQL/PostgreSQL dans .env
```

5. **Exécuter les migrations**

```bash
php artisan migrate
```

6. **Publier les assets Filament**

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

7. **Créer un utilisateur admin**

```bash
php artisan make:filament-user
```

8. **Configurer les queues (optionnel)**

```bash
# Dans .env, changer QUEUE_CONNECTION=redis
# Ou laisser database pour les tests
```

## Utilisation

### Démarrage du serveur

```bash
php artisan serve
```

### Accès à l'interface d'administration

-   URL : http://localhost:8000/admin
-   Utilisez les identifiants créés avec `make:filament-user`

### Traitement des queues

```bash
# Démarrer le worker de queue
php artisan queue:work

# Ou pour Redis
php artisan queue:work redis
```

### Tâches planifiées

```bash
# Exécuter manuellement le nettoyage
php artisan events:cleanup

# Ou configurer un cron job pour automatiser
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## API Endpoints

### Authentification

Toutes les routes API nécessitent un token d'authentification Sanctum.

#### Créer un token

```bash
curl -X POST http://localhost:8000/api/auth/tokens \
  -H "Content-Type: application/json" \
  -d '{"email": "user@example.com", "password": "password"}'
```

### Endpoints

#### POST /api/events

Ingérer un nouvel événement.

**Headers requis :**

```
Authorization: Bearer <token>
Content-Type: application/json
```

**Body :**

```json
{
    "type": "user_login",
    "payload": {
        "user_id": 123,
        "ip_address": "192.168.1.1",
        "user_agent": "Mozilla/5.0..."
    }
}
```

**Réponse (202 Accepted) :**

```json
{
    "message": "Event received and queued for processing",
    "event_id": 1
}
```

#### GET /api/analytics/summary

Récupérer les statistiques agrégées.

**Headers requis :**

```
Authorization: Bearer <token>
```

**Paramètres optionnels :**

-   `event_type` : Filtrer par type d'événement
-   `start_date` : Date de début (YYYY-MM-DD)
-   `end_date` : Date de fin (YYYY-MM-DD)

**Réponse :**

```json
{
    "data": [
        {
            "id": 1,
            "event_type": "user_login",
            "daily_count": 150,
            "date": "2024-01-15",
            "created_at": "2024-01-15T00:00:00.000000Z",
            "updated_at": "2024-01-15T00:00:00.000000Z"
        }
    ],
    "total_events": 150,
    "unique_event_types": 1
}
```

## Interface d'Administration (Filament)

### Fonctionnalités

#### Gestion des Événements

-   Liste de tous les événements reçus
-   Filtres par type et date
-   Action pour relancer le traitement d'un événement
-   Visualisation détaillée des payloads

#### Statistiques

-   Vue d'ensemble des AnalyticsSummary
-   Filtres par type d'événement et période
-   Totaux et agrégations automatiques
-   Tri par date (plus récent en premier)

### Actions Spéciales

#### Relancer le traitement d'un événement

Dans la liste des événements, cliquez sur l'action "Relancer le traitement" pour redispatch le job ProcessEvent.

## Jobs et Queues

### ProcessEvent Job

-   Traite les événements de manière asynchrone
-   Met à jour les AnalyticsSummary
-   Gestion d'erreurs avec logging
-   Retry automatique en cas d'échec

### Configuration des Queues

```env
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

## Tâches Planifiées

### CleanupEvents Command

Exécutée automatiquement chaque nuit à 2h du matin :

-   Supprime les anciens événements (30 jours par défaut)
-   Pré-calcule les statistiques complexes
-   Met à jour les AnalyticsSummary

**Exécution manuelle :**

```bash
php artisan events:cleanup --days=60
```

## Sécurité

### Authentification API

-   Laravel Sanctum pour les tokens d'API
-   Middleware `auth:sanctum` sur toutes les routes API
-   Tokens avec expiration configurable

### Interface d'Administration

-   Authentification Filament
-   Rôles et permissions configurables
-   Sessions sécurisées

## Monitoring et Logs

### Logs

-   Logs de traitement des événements
-   Logs d'erreurs des jobs
-   Logs de nettoyage automatique

### Monitoring des Queues

-   Suivi des jobs en échec
-   Métriques de performance
-   Interface de relance des jobs échoués

## Développement

### Structure du Code

```
app/
├── Console/Commands/CleanupEvents.php
├── Filament/Resources/
│   ├── EventResource.php
│   └── AnalyticsSummaryResource.php
├── Http/Controllers/Api/
│   ├── EventController.php
│   └── AnalyticsController.php
├── Jobs/ProcessEvent.php
├── Models/
│   ├── Event.php
│   └── AnalyticsSummary.php
└── Providers/ScheduleServiceProvider.php
```

### Tests

```bash
php artisan test
```

### Code Style

```bash
./vendor/bin/pint
```

## Déploiement

### Production

1. Configurer la base de données de production
2. Configurer Redis pour les queues
3. Configurer le cron job pour les tâches planifiées
4. Optimiser les performances (cache, opcache)
5. Configurer les logs et monitoring

### Variables d'environnement importantes

```env
APP_ENV=production
APP_DEBUG=false
QUEUE_CONNECTION=redis
DB_CONNECTION=mysql
CACHE_DRIVER=redis
SESSION_DRIVER=redis
```

## Support

Pour toute question ou problème, consultez :

-   Documentation Laravel : https://laravel.com/docs
-   Documentation Filament : https://filamentphp.com/docs
-   Issues du projet : [lien vers le repository]
