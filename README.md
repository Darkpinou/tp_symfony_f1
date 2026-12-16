# API infractions F1

API JSON sous Symfony 7.4 qui gère les pénalités (en points) et les amendes (en euros) données aux pilotes et aux écuries pendant une saison de Formule 1.

Membres du groupe : Guillaume Alessandri

## Prérequis

- PHP 8.2 ou plus, avec les extensions `pdo_mysql`, `openssl` et `sodium`
- Composer
- la CLI Symfony
- Docker, ou un serveur MySQL 8 déjà installé

Le fichier `.php-version` demande PHP 8.4 à la CLI Symfony. Si cette version n'est pas installée, la CLI prend celle du système.

## Installation

Installer les dépendances :

```bash
symfony composer install
```

Créer un fichier `.env.local` à la racine avec l'adresse de la base :

```dotenv
DATABASE_URL="mysql://f1:f1@127.0.0.1:3312/f1_tp_symfony?serverVersion=8.4.0&charset=utf8mb4"
```

Démarrer MySQL, puis générer les clés qui signent les jetons JWT :

```bash
docker compose up -d --wait
symfony console lexik:jwt:generate-keypair --skip-if-exists
```

Sous Windows, si la génération échoue avec `No such process`, PHP ne trouve pas sa configuration OpenSSL. Dans PowerShell, avant de relancer la commande :

```powershell
$env:OPENSSL_CONF = (symfony php -r "echo dirname(PHP_BINARY);") + "\extras\ssl\openssl.cnf"
```

La base `f1_tp_symfony` est créée au démarrage du conteneur. Avec un autre serveur MySQL, adapter `DATABASE_URL` et lancer `symfony console doctrine:database:create`.

Lancer le serveur :

```bash
symfony serve
```

L'API répond sur http://127.0.0.1:8000.
