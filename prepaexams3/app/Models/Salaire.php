<?php
namespace App\Models;
 
use PDO;
 
class Salaire
{
    public function __construct(private PDO $db) {}
 
    public function findAll(): array
    {
        return $this->db->query(
            'WITH v AS (
                SELECT date(date_heure_debut) AS jour, livreur_id, moto_id,
                       SUM(recette) AS versement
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
            SELECT x.jour, l.nom, m.immatriculation, x.versement, x.minimum,
                   CASE WHEN x.versement >= x.minimum THEN ts.taux_haut ELSE ts.taux_bas END AS pourcentage,
                   ROUND(x.versement * CASE WHEN x.versement >= x.minimum THEN ts.taux_haut ELSE ts.taux_bas END / 100.0) AS salaire
            FROM x
            JOIN livreur l ON l.id = x.livreur_id
            JOIN moto m ON m.id = x.moto_id
            JOIN taux_salaire ts ON ts.id = x.taux_id
            ORDER BY x.jour, l.nom'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}
 