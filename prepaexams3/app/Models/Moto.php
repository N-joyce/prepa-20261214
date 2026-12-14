<?php
namespace App\Models;
 
use PDO;
 
class Moto
{
    public function __construct(private PDO $db) {}
 
    private function select(string $sql, array $params = []): array
    {
        $requete = $this->db->prepare($sql);
        $requete->execute($params);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function findAll(): array
    {
        return $this->select('SELECT id, immatriculation FROM moto ORDER BY immatriculation');
    }
 
    public function disponibles(string $jour): array
    {
        return $this->select(
            'SELECT m.immatriculation FROM moto m
             WHERE NOT EXISTS (
                 SELECT 1 FROM panne p
                 WHERE p.moto_id = m.id
                   AND p.date_debut <= :jour
                   AND (p.date_fin IS NULL OR p.date_fin >= :jour)
             )
             ORDER BY m.immatriculation',
            [':jour' => $jour]
        );
    }
 
    public function tauxPannes(string $mois): array
    {
        return $this->select(
            "WITH RECURSIVE j(moto_id, jour, fin) AS (
                 SELECT moto_id, date_debut, COALESCE(date_fin, date('now', 'localtime')) FROM panne
                 UNION ALL
                 SELECT moto_id, date(jour, '+1 day'), fin FROM j WHERE jour < fin
             )
             SELECT m.immatriculation,
                    COUNT(DISTINCT j.jour) AS jours,
                    MIN(100, COUNT(DISTINCT j.jour) * 100.0 / 25) AS taux
             FROM moto m
             LEFT JOIN j ON j.moto_id = m.id AND strftime('%Y-%m', j.jour) = :mois
             GROUP BY m.id
             ORDER BY m.immatriculation",
            [':mois' => $mois]
        );
    }
}
 