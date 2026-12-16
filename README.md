# TP : API des infractions en Formule 1

Membres du groupe : Guillaume Alessandri

Ce TP est une API JSON sous Symfony 7.4. Elle gère les pénalités (en points) et les amendes (en euros) données aux pilotes et aux écuries.

## Prérequis

- PHP 8.2 ou plus (8.4 conseillé), avec les extensions `pdo_mysql`, `openssl` et `sodium`
- Composer 2 et la CLI Symfony
- Docker, qui lance MySQL 8.4 sur le port 3312

## Installation

```bash
git clone https://github.com/Darkpinou/tp_symfony_f1.git
cd tp_symfony_f1
symfony composer install
```

Créer un fichier `.env.local` à la racine :

```dotenv
DATABASE_URL="mysql://f1:f1@127.0.0.1:3312/f1_tp_symfony?serverVersion=8.4.0&charset=utf8mb4"
```

Puis lancer :

```bash
docker compose up -d --wait
symfony console lexik:jwt:generate-keypair --skip-if-exists
symfony console doctrine:migrations:migrate -n
symfony console doctrine:fixtures:load -n
symfony serve --no-tls
```

L'API répond sur http://127.0.0.1:8000. Les logs sont dans `var/log/dev.log`.

Sous Windows, si la génération des clés échoue avec `No such process`, lancer cette ligne dans PowerShell et recommencer :

```powershell
$env:OPENSSL_CONF = (symfony php -r "echo dirname(PHP_BINARY);") + "\extras\ssl\openssl.cnf"
```

## Comptes de test

Le mot de passe est `password` pour les deux comptes : `admin@f1.test` (administrateur) et `user@f1.test` (utilisateur simple).

## Routes

| Méthode | Route | Accès | Rôle |
|---|---|---|---|
| POST | `/api/login` | public | Renvoie un token JWT |
| GET | `/api/drivers/starters` | connecté | Liste les titulaires et leur écurie |
| PATCH | `/api/teams/{id}/drivers` | connecté | Modifie les pilotes d'une écurie |
| GET | `/api/infractions` | connecté | Liste les infractions, filtres `team`, `driver` et `date` |
| POST | `/api/infractions` | admin | Ajoute une amende, une pénalité ou les deux |

Le token s'envoie dans l'en-tête `Authorization: Bearer <token>`. Les filtres se combinent : `/api/infractions?team=1&date=2026-06-07`. Les identifiants changent à chaque chargement des fixtures, la liste des titulaires permet de les retrouver.

Connexion :

```json
{"email": "admin@f1.test", "password": "password"}
```

Modification des pilotes (`firstName`, `lastName`, `startedAt` et `role` sont facultatifs) :

```json
{"drivers": [{"id": 2, "role": "reserviste"}, {"id": 3, "role": "titulaire"}]}
```

Ajout d'une infraction (`driverId` ou `teamId`, pas les deux) :

```json
{"raceName": "Grand Prix de Monza", "description": "Collision", "occurredAt": "2026-09-06", "penaltyPoints": 5, "fineAmount": 1000, "driverId": 1}
```

Codes HTTP : 200, 201, 400 (donnée mal formée), 401 (pas de token valide), 403 (pas admin), 404, 405, 422 (règle du sujet non respectée) et 500.

## Choix faits sur le sujet

- Toutes les routes demandent un token, sauf la connexion.
- Une infraction vaut 12 points au maximum, et un pilote ne peut pas perdre plus de points qu'il ne lui en reste.
- Une pénalité donnée à une écurie reste dans l'historique et ne touche pas aux licences des pilotes.
- Le filtre par écurie inclut les infractions de ses pilotes.
- Un titulaire suspendu reste dans la liste des titulaires, avec son statut.
