<?php
namespace App\Controllers;
 
use App\Models\Moto;
use Flight;
 
class MotoController
{
    public function index(): void
    {
        $this->afficher();
    }
 
    public function ajouterPanne(): void
    {
        $data = Flight::request()->data;
        $moto = (int) $data->moto;
        $debut = (string) $data->date_debut;
        $fin = (string) $data->date_fin;
 
        if ($moto <= 0 || $debut === '') {
            $this->afficher('Choisissez une moto et une date de début.');
            return;
        }
        if ($fin !== '' && $fin < $debut) {
            $this->afficher('La date de fin doit être après la date de début.');
            return;
        }
 
        $requete = Flight::db()->prepare(
            'INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (:moto, :debut, :fin)'
        );
        $requete->execute([
            ':moto' => $moto,
            ':debut' => $debut,
            ':fin' => $fin === '' ? null : $fin
        ]);
        Flight::redirect('/Motos');
    }
 
    private function afficher(string $error = ''): void
    {
        $query = Flight::request()->query;
        $jour = (string) $query->jour ?: date('Y-m-d');
        $mois = (string) $query->mois ?: date('Y-m');
        $model = new Moto(Flight::db());
 
        Flight::render('Motos', [
            'motos' => $model->findAll(),
            'disponibles' => $model->disponibles($jour),
            'taux' => $model->tauxPannes($mois),
            'jour' => $jour,
            'mois' => $mois,
            'error' => $error
        ]);
    }
}
 