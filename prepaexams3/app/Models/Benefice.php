<?php
namespace App\Models;
 
use PDO;
 
class Benefice
{
    public function __construct(private PDO $db) {}
 
    public function parMoto(): array
    {
        return $this->db->query(
            'SELECT m.immatriculation, SUM(t.recette - t.carburant) AS benefice
             FROM tournee t
             JOIN moto m ON m.id = t.moto_id
             GROUP BY m.id
             ORDER BY benefice DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function parJour(): array
    {
        return $this->db->query(
            'SELECT date(date_heure_debut) AS jour, SUM(recette - carburant) AS benefice
             FROM tournee
             GROUP BY date(date_heure_debut)
             ORDER BY jour'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function meilleuresTournees(): array
    {
        return $this->db->query(
            'SELECT * FROM (
                SELECT date(t.date_heure_debut) AS jour,
                       time(t.date_heure_debut) AS heure,
                       m.immatriculation, l.nom, z.nom AS zone,
                       t.recette - t.carburant AS benefice,
                       RANK() OVER (PARTITION BY date(t.date_heure_debut)
                                    ORDER BY t.recette - t.carburant DESC) AS rang
                FROM tournee t
                JOIN moto m ON m.id = t.moto_id
                JOIN livreur l ON l.id = t.livreur_id
                JOIN trajet tr ON tr.id = t.trajet_id
                JOIN zone z ON z.id = tr.zone_id
             )
             WHERE rang = 1
             ORDER BY jour'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}
 