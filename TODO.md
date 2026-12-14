# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom |RAKOTOVAO Joyce Ritchy Armel |
| Étudiant 1 : numéro étudiant |4658|
| Étudiant 1 : user Git |N-1|
| Étudiant 2 : nom, prénom | RALAINONY Ny Sariaka Mathieu|
| Étudiant 2 : numéro étudiant | 5039 |
| Étudiant 2 : user Git | mathieuUwU|
| SGBD choisi (MySQL ou PostgreSQL) | SQLite |
| Lien du dépôt Git |https://github.com/N-1/prepa-20261214.git |
| Date de dernière mise à jour |14-12-2026 - 16:25|

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation |6 / 6 |
| 1. Conception de la base | 6/ 8 |
| 2. Jeu de données de test | 6/ 6 |
| 3. Saisie des tournées | 5/ 5 |
| 4. Requêtes : bénéfices et rentabilité |6 / 6 |
| 5. Pannes et disponibilité | 4/ 5 |
| 6. Salaire des livreurs | 4/ 7 |
| 7. Application web (Flight MVC) | / 7 |
| 8. Finalisation | / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant | 1 | Fait | |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée |2 | Fait | |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | 1| Fait | |
| [x] | Connexion à la base configurée et testée | 2| Fait | |
| [x] | Répartition des tâches entre les deux membres du binôme | 1| Fait | |
| [x] | Lecture complète du sujet et liste des questions au besoin |2 | Fait | |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | 2| Fait | |
| [x] | Modèle conceptuel de données (MCD) dessiné | 2|fait | |
| [x] | Modèle logique de données (MLD) rédigé | 2| fait | |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison | 2| Fait |plutot : depot,etudiant,moto,zone|
| [ ] | Distance en km définie par couple (dépôt de départ, zone de livraison) |1 | Fait | |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | 1| Fait | depot et zone manquant|
| [x] | Table des pannes de moto (date de début, date de fin) | 1| À faire | |
| [ ] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | | À faire | |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé | 1 | Fait | À lancer après create_tables.sql |
| [x] | Au moins 4 motos et 4 livreurs | 2| Fait | |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | 1 | Fait | 8 distances |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | 2 | Fait | 111 tournées, nov. et déc. 2026 |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | 1 | Fait | Chaque livreur change de moto selon les jours |
| [x] | Pannes insérées, dont une qui chevauche deux mois | 2 | Fait | Moto 3 : 28/11 au 03/12 |


## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début | 1 | Fait | `/TourneeForm`, champ `datetime-local` |
| [x] | Formulaire de saisie : date et heure de fin | 1 | Fait | |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | 1 | Fait | |
| [x] | Formulaire de saisie : montant du carburant | 1 | Fait | |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | 1 | Fait | `TourneeController` : fin > début, pas de chevauchement, un seul binôme moto/livreur par jour, moto non en panne |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur correspondant | 1 | Fait | `Models/Journal.php`, page `/Journal` (filtre par jour) |
| [x] | 1.a Colonne « kilomètres effectués » | 1 | Fait | 2 × distance (aller + retour) |
| [x] | 1.b Colonne « montant recette » | 1 | Fait | |
| [x] | 1.c Colonne « montant carburant » | 1 | Fait | |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | 1 | Fait | `Benefice::parMoto`, page `/Benefice` |
| [x] | 3. Total du montant bénéfice par jour | 1 | Fait | `Benefice::parJour` |
| [x] | 4. Tournées les plus rentables par jour | 1 | Fait | `Benefice::meilleuresTournees` (RANK par jour) |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet. **Pas encore créé** (les requêtes sont dans `app/Models`).

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto | 1 | Fait | `/Motos`, route `POST /pannes` ; date de fin facultative |
| [x] | 1. Motos disponibles à une date donnée (non en panne à cette date) | 1 | Fait | `Moto::disponibles` |
| [x] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | 1 | Fait | `Moto::tauxPannes`, plafonné à 100 % |
| [ ] | Cas testé : panne à cheval sur deux mois | | À faire | Aucune panne de ce type dans les données |
| [ ] | Résultats vérifiés à la main sur un exemple | 1 | En cours | DEF-456 : 2 j / 25 = 8 % OK ; à refaire sur panne à cheval |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie du versement minimum par moto | 1 | En cours | Table `versement_minimum` remplie ; pas encore de formulaire |
| [x] | Versement du jour = total des recettes de la moto pour la journée | 1 | Fait | `Models/Salaire.php` |
| [x] | Règle : 25 % du versement si versement ≥ minimum | 1 | Fait | |
| [x] | Règle : 8 % du versement si versement < minimum | 1 | Fait | |
| [ ] | Pourcentages (25 % et 8 %) modifiables depuis l'application | | À faire | Table `taux_salaire` prête, page de saisie à créer |
| [x] | Affichage du salaire journalier de chaque livreur | 1 | Fait | Page `/Salaire` |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | | À faire | Dépend de la page de paramétrage (historique par `date_effet`) |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Routes définies et documentées | 2 | En cours | Définies dans `app/config/routes.php` ; documentation à écrire dans le README |
| [x] | Page liste journalière motos / livreurs (requête 1) | 2 | Fait | `/Journal` |
| [x] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | 1 | Fait | `/Benefice` |
| [x] | Page des tournées les plus rentables par jour (requête 4) | 2 | Fait | Section de `/Benefice` |
| [x] | Pages pannes : saisie, motos disponibles, taux de pannes | 2 | Fait | `/Motos` |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | 2 | En cours | `/Salaire` fait ; paramétrage à créer |
| [x] | Navigation entre les pages (menu) | 2 | Fait | `app/views/layout.php` |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | | À faire | |
| [x] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | | À faire | |
| [x] | `README.md` : installation, identifiants de test, répartition du travail | | À faire | |
| [x] | Dernier commit poussé avant l'heure limite | | À faire | Push GitHub bloqué par le réseau (erreur TLS) |
| [x] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | | À faire | |

---

## Journal de bord

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| 14/12/2026 | Application Flight en place : saisie des tournées, journal, bénéfices, pannes, salaires | Erreur PDO « could not find driver » (installer `php-sqlite3`) ; `git push` impossible (réseau / TLS) | Page de paramétrage (versement minimum, pourcentages) |
| | | | Jeu de données sur 2 mois avec panne à cheval |
| | | | `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, README |


