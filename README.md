# MEMFA API

## Description

MEMFA API est une application PHP/MySQL conçue pour gérer le contenu multimédia, les actualités, les lives, les audios, les livres et les dons via une API REST simple. Elle inclut également un espace d'administration pour la gestion des contenus et des messages.

## Fonctionnalités

- API RESTful pour :
  - lister les actualités publiées
  - consulter une actualité par ID
  - récupérer l'état du live en cours
  - lister tous les lives
  - lister les audios/podcasts
  - lister les livres
  - enregistrer un don
  - consulter la liste des dons
- Administration via interface web pour gérer les actualités, les audios, les lives, les livres, les messages et notifications.
- Connexion sécurisée de l'administrateur avec `password_verify`.
- Accès fichier de configuration unique dans `config/db.php`.
- Envoi d'emails possible via `PHPMailer` (`composer` dependency).
- Contrôles CORS prêts pour une interface front-end en `localhost:3000`.

## Architecture

- `public/index.php` : point d'entrée de l'API.
- `admin/` : interface d'administration.
- `config/db.php` : configuration de la connexion à la base de données.
- `controllers/` : logique métier de l'API.
- `models/` : accès aux données et requêtes SQL.
- `data/` : fichiers SQL pour initialiser la base de données.
- `public/uploads/` : stockage des médias et des covers.

## Prérequis

- PHP 7.x ou supérieur
- MySQL / MariaDB
- Composer
- Serveur web local (XAMPP, WAMP, etc.)

## Installation

1. Copier le projet dans votre répertoire web, par exemple `c:\xampp\htdocs\memfa-api`.
2. Installer les dépendances :

```bash
composer install
```

3. Importer la base de données :

- `data/memfa_db.sql`
- éventuellement `data/add_missing_tables.sql`, `data/add_test_messages.sql`, `data/add_test_notifications.sql`

4. Configurer la connexion MySQL. En local, les valeurs par défaut de `config/db.php` utilisent XAMPP :

```php
private $host = "localhost";
private $db_name = "memfa_db";
private $username = "root";
private $password = "";
```

En production, définir ces variables dans la configuration de l'hébergeur (le fichier `.env` n'est pas chargé automatiquement par PHP) :

```text
DB_HOST=...
DB_NAME=...
DB_USER=...
DB_PASSWORD=...
FRONTEND_URLS=https://memfa.vercel.app,http://localhost:3000
```

La base de production doit également être initialisée avec `data/memfa_db.sql`. L'URL appelée par le frontend doit pointer vers l'installation PHP, par exemple `https://votre-domaine-api/public/index.php?action=getActualites`, et non vers l'URL du frontend Vercel.

5. Si nécessaire, ajuster les paramètres SMTP dans `.env` ou le code d’envoi d’e-mails.

## Utilisation

### API

Accéder à l’API via `public/index.php` avec le paramètre `action` :

- `GET public/index.php?action=getActualites`
- `GET public/index.php?action=getActualiteById&id={id}`
- `GET public/index.php?action=getLiveStatus`
- `GET public/index.php?action=getAllLives`
- `GET public/index.php?action=getAudios`
- `GET public/index.php?action=getLivres`
- `POST public/index.php?action=createDonation`
  - payload JSON : `donor_name`, `amount`, `payment_method`, `transaction_id`, `message`
- `GET public/index.php?action=getDonations`

### Interface Admin

Ouvrir le panneau d'administration :

```text
http://localhost/memfa-api/admin/index.php
```

### Exemple de route

```text
http://localhost/memfa-api/public/index.php?action=getActualites
```

## Sécurité

- Utilisation de PDO avec `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`
- `PDO::ATTR_EMULATE_PREPARES = false` pour utiliser les requêtes préparées réelles
- Encodage UTF-8 forcé via `SET NAMES utf8mb4`
- Authentification admin avec mot de passe hashé

## Bonnes pratiques

- Ne pas versionner `.env` contenant des secrets
- Vérifier que les fichiers uploadés sont correctement protégés
- Désactiver l’affichage des erreurs en production
- Utiliser HTTPS en production

## Améliorations possibles

- Ajouter une gestion d’API token ou OAuth
- Ajouter une validation plus stricte des données POST
- Externaliser la configuration dans un fichier `.env`
- Ajouter des tests automatisés
- Documenter chaque endpoint avec Swagger/OpenAPI

## Configuration de production

Le fichier `.env` doit être placé à la racine de `memfa-api` et contenir les identifiants de la base de production :

```text
DB_HOST=...
DB_NAME=...
DB_USER=...
DB_PASSWORD=...
FRONTEND_URLS=https://memfa.vercel.app
```

L’API charge maintenant automatiquement ce fichier. Sur un hébergement qui fournit les variables d’environnement directement, celles-ci restent prioritaires.

Après configuration, tester :

```text
http://admin-memfa.site.je/public/?action=getActualites
```

La réponse doit être un tableau JSON contenant les actualités publiées. Vérifier aussi que `memfa_db.sql` a été importé dans la base indiquée par `DB_NAME`.

## Contacts

Pour toute question, utilisez les informations du projet ou du responsable technique.
