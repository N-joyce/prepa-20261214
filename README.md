# Coopérative de livraison à moto — TP Préparation Examen (décembre 2026)

Application web de gestion d'une coopérative de livraison à moto à Antananarivo : saisie des tournées, bénéfices, pannes des motos et salaires des livreurs.

- **Technique :** PHP, framework Flight (MVC), base SQLite
- **Groupe :** RAKOTOVAO Joyce Ritchy Armel (4658, `N-joyce`) et RALAINONY Ny Sariaka Mathieu (5039, `mathieuUwU`)
- **Dépôt :** https://github.com/N-joyce/prepa-20261214.git

## Installation

Prérequis : PHP 8 ou plus avec l'extension SQLite, et Composer.

```bash
# Ubuntu / Debian : extension SQLite pour PHP
sudo apt install php-sqlite3

git clone https://github.com/N-joyce/prepa-20261214.git
cd prepa-20261214/prepaexams3

composer install                 # installe Flight
php database/init.php            # crée database/app.sqlite avec le jeu de test
php -S localhost:8000 -t public  # lance le serveur
```

Ouvrir ensuite http://localhost:8000. Pour repartir d'une base neuve, relancer `php database/init.php` (la base est recréée entièrement).

Si `php database/init.php` répond « could not find driver », l'extension `pdo_sqlite` manque : installer `php-sqlite3` (voir plus haut) et vérifier avec `php -m | grep -i sqlite`.

## Identifiants de test

Il n'y a **pas d'authentification** : toutes les pages sont accessibles directement. Les données de test (motos, livreurs, dépôts, zones, tournées, pannes, taux) sont créées par `database/init.php`.

## Pages et routes

Les routes sont déclarées dans `app/config/routes.php`.

| Méthode | Route | Rôle |
|---|---|---|
| GET | `/` et `/TourneeForm` | Formulaire de saisie d'une tournée |
| POST | `/TourneeForm` | Enregistre la tournée après contrôles |
| GET | `/Journal` | Liste par jour des motos et livreurs : km, recette, carburant (`?jour=AAAA-MM-JJ`) |
| GET | `/Benefice` | Bénéfice par moto, par jour, et tournée la plus rentable de chaque jour |
| GET | `/Motos` | Motos disponibles à une date (`?jour=`) et taux de pannes d'un mois (`?mois=AAAA-MM`) |
| POST | `/pannes` | Enregistre une période de panne |
| GET | `/Salaire` | Salaire journalier de chaque livreur |

Le menu de navigation est dans `app/views/layout.php`.

## Structure du projet

```
prepaexams3/
├── app/
│   ├── Controllers/   TourneeController, JournalController, BeneficeController, MotoController, SalaireController
│   ├── Models/        Tournee, Journal, Benefice, Moto, Salaire
│   ├── config/        config.php (connexion), routes.php
│   └── views/         pages et layout.php (menu)
├── database/          init.php, app.sqlite
├── public/            index.php (point d'entrée)
├── requetes.sql       requêtes du TP numérotées comme dans le sujet
└── composer.json
```

## Base de données

| Table | Rôle |
|---|---|
| `moto` | Motos (immatriculation) |
| `livreur` | Livreurs |
| `depot` | Dépôts de départ |
| `zone` | Zones de livraison |
| `trajet` | Distance en km pour chaque couple (dépôt, zone) |
| `tournee` | Tournées : moto, livreur, trajet, début, fin, recette, carburant |
| `panne` | Périodes de panne d'une moto (`date_fin` vide = panne en cours) |
| `versement_minimum` | Versement minimum par moto, historisé par `date_effet` |
| `taux_salaire` | Pourcentages du salaire (25 % et 8 %), historisés par `date_effet` |

### Règles de gestion

- Une tournée est faite par un seul livreur avec une seule moto, du début à la fin. Un livreur peut changer de moto d'un jour à l'autre, jamais en cours de tournée.
- Une tournée part d'un dépôt vers une zone (aller), puis revient au dépôt (retour). La distance dépend du couple (dépôt, zone).
- Bénéfice d'une tournée = recette − carburant.
- Une moto peut avoir plusieurs pannes. Le taux de pannes d'un mois = jours de panne / 25 jours de travail, en pourcentage.
- Versement du jour d'une moto = total de ses recettes de la journée. Le livreur gagne 25 % du versement s'il est supérieur ou égal au versement minimum de la moto, 8 % sinon.
- Les pourcentages et le versement minimum sont historisés : le salaire d'un jour utilise la dernière ligne dont `date_effet` est antérieure ou égale à ce jour. Modifier les taux ne change donc pas les anciens salaires.

### Contrôles à la saisie d'une tournée

La fin doit être postérieure au début ; la moto ne doit pas être en panne ; ni la moto ni le livreur ne peuvent être sur deux tournées en même temps ; un jour donné, un livreur garde la même moto.

## Requêtes SQL

`requetes.sql` contient les requêtes du sujet : journal par jour, bénéfice par moto et par jour, tournées les plus rentables, motos disponibles, taux de pannes par mois, salaire journalier. Pour les lancer :

```bash
sqlite3 database/app.sqlite < requetes.sql
```


