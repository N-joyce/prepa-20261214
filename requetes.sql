-- requetes.sql : requetes du TP (SQLite), numerotees comme dans le sujet.
-- Base : database/app.sqlite (creee par php database/init.php)
-- Lancer : sqlite3 database/app.sqlite < requetes.sql
-- Les dates en exemple (2026-12-10, 2026-12) sont a adapter.


-- =====================================================================
-- PARTIE A : TOURNEES, BENEFICES ET RENTABILITE
-- =====================================================================

-- 1. Liste par jour des motos et du livreur correspondant
--    1.a km effectues : aller + retour = 2 x distance du trajet
--    1.b montant recette
--    1.c montant carburant
SELECT date(t.date_heure_debut)  AS jour,
       m.immatriculation         AS moto,
       l.nom                     AS livreur,
       SUM(2 * tr.distance_km)   AS km_effectues,
       SUM(t.recette)            AS montant_recette,
       SUM(t.carburant)          AS montant_carburant
FROM tournee t
JOIN moto    m  ON m.id  = t.moto_id
JOIN livreur l  ON l.id  = t.livreur_id
JOIN trajet  tr ON tr.id = t.trajet_id
GROUP BY date(t.date_heure_debut), m.id, l.id
ORDER BY jour, moto;

-- 1 (pour un jour donne)
SELECT date(t.date_heure_debut)  AS jour,
       m.immatriculation         AS moto,
       l.nom                     AS livreur,
       SUM(2 * tr.distance_km)   AS km_effectues,
       SUM(t.recette)            AS montant_recette,
       SUM(t.carburant)          AS montant_carburant
FROM tournee t
JOIN moto    m  ON m.id  = t.moto_id
JOIN livreur l  ON l.id  = t.livreur_id
JOIN trajet  tr ON tr.id = t.trajet_id
WHERE date(t.date_heure_debut) = '2026-12-10'
GROUP BY date(t.date_heure_debut), m.id, l.id
ORDER BY moto;


-- 2. Total du montant benefice par moto (benefice = recette - carburant)
SELECT m.immatriculation       AS moto,
       SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN moto m ON m.id = t.moto_id
GROUP BY m.id
ORDER BY benefice DESC;


-- 3. Total du montant benefice par jour
SELECT date(date_heure_debut)  AS jour,
       SUM(recette - carburant) AS benefice
FROM tournee
GROUP BY date(date_heure_debut)
ORDER BY jour;


-- 4. Tournees les plus rentables par jour (ex aequo conserves)
SELECT jour, heure, moto, livreur, zone, benefice
FROM (
    SELECT date(t.date_heure_debut) AS jour,
           time(t.date_heure_debut) AS heure,
           m.immatriculation        AS moto,
           l.nom                    AS livreur,
           z.nom                    AS zone,
           t.recette - t.carburant  AS benefice,
           RANK() OVER (PARTITION BY date(t.date_heure_debut)
                        ORDER BY t.recette - t.carburant DESC) AS rang
    FROM tournee t
    JOIN moto    m  ON m.id  = t.moto_id
    JOIN livreur l  ON l.id  = t.livreur_id
    JOIN trajet  tr ON tr.id = t.trajet_id
    JOIN zone    z  ON z.id  = tr.zone_id
)
WHERE rang = 1
ORDER BY jour;


-- =====================================================================
-- PARTIE B : PANNES ET DISPONIBILITE
-- =====================================================================

-- Saisie d'une panne (date_fin NULL = panne en cours)
-- INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (2, '2026-12-07', '2026-12-08');

-- 1. Motos disponibles a une date donnee (non en panne ce jour-la)
SELECT m.immatriculation
FROM moto m
WHERE NOT EXISTS (
    SELECT 1 FROM panne p
    WHERE p.moto_id = m.id
      AND p.date_debut <= '2026-12-09'
      AND (p.date_fin IS NULL OR p.date_fin >= '2026-12-09')
)
ORDER BY m.immatriculation;


-- 2. Taux de pannes par mois et par moto, en pourcentage
--    (une moto doit travailler 25 jours par mois : taux = jours de panne / 25, plafonne a 100 %)
--    La CTE recursive decoupe chaque panne en jours, ce qui gere les pannes a cheval sur deux mois.
--    Une panne sans date de fin court jusqu'a aujourd'hui.
WITH RECURSIVE j(moto_id, jour, fin) AS (
    SELECT moto_id, date_debut, COALESCE(date_fin, date('now', 'localtime')) FROM panne
    UNION ALL
    SELECT moto_id, date(jour, '+1 day'), fin FROM j WHERE jour < fin
)
SELECT strftime('%Y-%m', j.jour)               AS mois,
       m.immatriculation                       AS moto,
       COUNT(DISTINCT j.jour)                  AS jours_en_panne,
       MIN(100, COUNT(DISTINCT j.jour) * 100.0 / 25) AS taux_pannes_pct
FROM j
JOIN moto m ON m.id = j.moto_id
GROUP BY mois, m.id
ORDER BY mois, moto;

-- 2 (pour un mois donne, avec toutes les motos, meme sans panne : version de l'application)
WITH RECURSIVE j(moto_id, jour, fin) AS (
    SELECT moto_id, date_debut, COALESCE(date_fin, date('now', 'localtime')) FROM panne
    UNION ALL
    SELECT moto_id, date(jour, '+1 day'), fin FROM j WHERE jour < fin
)
SELECT m.immatriculation,
       COUNT(DISTINCT j.jour)                  AS jours_en_panne,
       MIN(100, COUNT(DISTINCT j.jour) * 100.0 / 25) AS taux_pannes_pct
FROM moto m
LEFT JOIN j ON j.moto_id = m.id AND strftime('%Y-%m', j.jour) = '2026-12'
GROUP BY m.id
ORDER BY m.immatriculation;


-- =====================================================================
-- PARTIE C : SALAIRE DES LIVREURS
-- =====================================================================

-- Saisie du versement minimum d'une moto (historise par date d'effet)
-- INSERT INTO versement_minimum (moto_id, date_effet, montant) VALUES (1, '2026-12-01', 30000);

-- Modification des pourcentages (historisee : les anciens jours gardent l'ancien taux)
-- INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES ('2026-12-12', 30, 10);

-- 1. Salaire journalier de chaque livreur
--    versement du jour = total des recettes de la moto pour la journee
--    salaire = taux_haut % du versement si versement >= minimum, sinon taux_bas %
--    minimum et taux pris a la date du jour (derniere ligne dont date_effet <= jour)
WITH v AS (
    SELECT date(date_heure_debut) AS jour, livreur_id, moto_id,
           SUM(recette)           AS versement
    FROM tournee
    GROUP BY date(date_heure_debut), livreur_id, moto_id
), x AS (
    SELECT v.*,
           (SELECT montant FROM versement_minimum vm
            WHERE vm.moto_id = v.moto_id AND vm.date_effet <= v.jour
            ORDER BY vm.date_effet DESC, vm.id DESC LIMIT 1) AS minimum,
           (SELECT id FROM taux_salaire ts
            WHERE ts.date_effet <= v.jour
            ORDER BY ts.date_effet DESC, ts.id DESC LIMIT 1) AS taux_id
    FROM v
)
SELECT x.jour,
       l.nom             AS livreur,
       m.immatriculation AS moto,
       x.versement,
       x.minimum,
       CASE WHEN x.versement >= x.minimum THEN ts.taux_haut ELSE ts.taux_bas END AS pourcentage,
       ROUND(x.versement * CASE WHEN x.versement >= x.minimum THEN ts.taux_haut ELSE ts.taux_bas END / 100.0) AS salaire
FROM x
JOIN livreur      l  ON l.id  = x.livreur_id
JOIN moto         m  ON m.id  = x.moto_id
JOIN taux_salaire ts ON ts.id = x.taux_id
ORDER BY x.jour, l.nom;
