# AnimalertFlight

Application web de gestion vétérinaire réalisée avec PHP et FlightPHP. Les données sont stockées dans une base SQLite.

## Prérequis

- PHP 8.0 ou supérieur
- Composer
- L'extension PHP `pdo_sqlite`
- La commande `sqlite3` pour initialiser la base de données

Vérifiez que PHP et les extensions nécessaires sont disponibles :

```bash
php -v
php -m | grep -i pdo_sqlite
composer --version
sqlite3 --version
```

## Installation

1. Récupérez le projet et entrez dans son dossier :

   ```bash
   git clone <url-du-depot>
   cd AnimalertFlight
   ```

2. Installez les dépendances PHP :

   ```bash
   composer install
   ```

3. Créez la configuration locale à partir du modèle si `app/config/config.php` n'existe pas :

   ```bash
   cp app/config/config_sample.php app/config/config.php
   ```

   Dans `app/config/config.php`, configurez le chemin de la base SQLite :

   ```php
   'database' => [
       'file_path' => __DIR__ . '/../../base/animalert.sqlite',
   ],
   ```

   Ce fichier contient la configuration propre à votre machine et ne doit pas être partagé.

4. Initialisez la base de données, uniquement si elle n'a pas déjà été créée :

   ```bash
   sqlite3 base/animalert.sqlite < base/script.sql
   sqlite3 base/animalert.sqlite < base/seed.sql
   ```

   `script.sql` crée les tables et `seed.sql` ajoute des données de démonstration. Ne rejouez pas ces commandes sur une base déjà initialisée : les tables existent déjà et les données seraient dupliquées.

## Lancement

À la racine du projet, démarrez le serveur PHP intégré :

```bash
composer start
```

L'application est alors accessible à l'adresse [http://localhost:8000](http://localhost:8000). Arrêtez le serveur avec `Ctrl+C`.

Le serveur peut également être lancé directement avec PHP :

```bash
php -S localhost:8000 -t public
```

## Base de données

- Schéma : `base/script.sql`
- Données de démonstration : `base/seed.sql`
- Fichier SQLite utilisé par défaut : `base/animalert.sqlite`

Pour repartir d'une base vierge sans toucher à la base du projet, créez-en une autre et pointez `database.file_path` vers ce fichier avant de lancer les commandes SQL :

```bash
sqlite3 base/animalert-dev.sqlite < base/script.sql
sqlite3 base/animalert-dev.sqlite < base/seed.sql
```

## Dépannage

- **« Config file not found »** : créez `app/config/config.php` depuis `app/config/config_sample.php`.
- **Erreur de pilote PDO SQLite** : activez ou installez l'extension PHP `pdo_sqlite`, puis vérifiez sa présence avec `php -m`.
- **Erreur d'ouverture de base SQLite** : vérifiez que le chemin `database.file_path` est correct et que le processus PHP peut lire et écrire dans le dossier `base`.
- **Port 8000 déjà utilisé** : lancez le serveur sur un autre port, par exemple `php -S localhost:8001 -t public`.