<?php
namespace App\Models;
 
use PDO;
 
class Journal
{
    public function __construct(private PDO $db) {}
 
    public function findAll(string $jour = ''): array
    {
        $sql = 'SELECT date(t.date_heure_debut) AS jour, m.immatriculation, l.nom,
                       SUM(2 * tr.distance_km) AS km,
                       SUM(t.recette) AS recette,
                       SUM(t.carburant) AS carburant
                FROM tournee t
                JOIN moto m ON m.id = t.moto_id
                JOIN livreur l ON l.id = t.livreur_id
                JOIN trajet tr ON tr.id = t.trajet_id';
        $params = [];
        if ($jour !== '') {
            $sql .= ' WHERE date(t.date_heure_debut) = :jour';
            $params[':jour'] = $jour;
        }
        $sql .= ' GROUP BY date(t.date_heure_debut), m.id, l.id
                  ORDER BY date(t.date_heure_debut), m.immatriculation';
 
        $requete = $this->db->prepare($sql);
        $requete->execute($params);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}
 