<?php
namespace App\Models;
 
use PDO;
 
class Tournee{
 
    public function __construct(private PDO $db){}
 
    private function select(string $sql, array $params = []): array{
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function getMotos(): array{
        return $this->select('SELECT id, immatriculation FROM moto ORDER BY immatriculation');
    }
 
    public function getLivreurs(): array{
        return $this->select('SELECT id, nom FROM livreur ORDER BY nom');
    }
 
    public function getTrajets(): array{
        return $this->select(
            'SELECT tr.id, d.nom AS depot, z.nom AS zone, tr.distance_km
             FROM trajet tr
             JOIN depot d ON d.id = tr.depot_id
             JOIN zone z ON z.id = tr.zone_id
             ORDER BY d.nom, z.nom'
        );
    }
 
    public function exists(string $table, int $id): bool{
        if (!in_array($table, ['moto', 'livreur', 'trajet'], true)) {
            return false;
        }
        return (bool) $this->select("SELECT 1 FROM $table WHERE id = ?", [$id]);
    }
 
    public function motoEnPanne(int $moto, string $debut, string $fin): bool{
        return (bool) $this->select(
            'SELECT 1 FROM panne
             WHERE moto_id = ?
               AND date_debut <= date(?)
               AND (date_fin IS NULL OR date_fin >= date(?))',
            [$moto, $fin, $debut]
        );
    }
 
    public function chevauche(int $moto, int $livreur, string $debut, string $fin): bool{
        return (bool) $this->select(
            'SELECT 1 FROM tournee
             WHERE (moto_id = ? OR livreur_id = ?)
               AND date_heure_debut < ?
               AND date_heure_fin > ?',
            [$moto, $livreur, $fin, $debut]
        );
    }
 
    public function conflitDuJour(int $moto, int $livreur, string $debut): bool{
        return (bool) $this->select(
            'SELECT 1 FROM tournee
             WHERE date(date_heure_debut) = date(?)
               AND ((livreur_id = ? AND moto_id <> ?)
                 OR (moto_id = ? AND livreur_id <> ?))',
            [$debut, $livreur, $moto, $moto, $livreur]
        );
    }
}
 