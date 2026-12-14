<?php
namespace App\Controllers;
 
use App\Models\Tournee;
use DateTime;
use Flight;
 
class TourneeController
{
    // formulaire
    public function showTourneeForm(): void
    {
        $this->afficher();
    }
 
    public function tourneeForm(): void
    {
        $data = Flight::request()->data;
        $moto = (int) $data->moto;
        $livreur = (int) $data->livreur;
        $trajet = (int) $data->trajet;
        $debut = DateTime::createFromFormat('Y-m-d\TH:i', (string) $data->date_heure_debut);
        $fin = DateTime::createFromFormat('Y-m-d\TH:i', (string) $data->date_heure_fin);
        $recette = (string) $data->recette;
        $carburant = (string) $data->carburant;
 
        if ($moto <= 0 || $livreur <= 0 || $trajet <= 0 || !$debut || !$fin || !ctype_digit($recette) || !ctype_digit($carburant)) {
            $this->afficher('Veuillez remplir correctement tous les champs.');
            return;
        }
 
        $debut = $debut->format('Y-m-d H:i:00');
        $fin = $fin->format('Y-m-d H:i:00');
        $model = new Tournee(Flight::db());
 
        if (!$model->exists('moto', $moto) || !$model->exists('livreur', $livreur) || !$model->exists('trajet', $trajet)) {
            $this->afficher('Moto, livreur ou trajet inconnu.');
        } elseif ($fin <= $debut) {
            $this->afficher('La fin doit être après le début.');
        } elseif ($model->motoEnPanne($moto, $debut, $fin)) {
            $this->afficher('Cette moto est en panne à cette date.');
        } elseif ($model->chevauche($moto, $livreur, $debut, $fin)) {
            $this->afficher('La moto ou le livreur est déjà en tournée à cette heure.');
        } elseif ($model->conflitDuJour($moto, $livreur, $debut)) {
            $this->afficher('Ce jour-là, la moto ou le livreur est déjà dans un autre binôme.');
        } else {
            $requete = Flight::db()->prepare(
                'INSERT INTO tournee (moto_id, livreur_id, trajet_id, date_heure_debut, date_heure_fin, recette, carburant)
                 VALUES (:moto, :livreur, :trajet, :debut, :fin, :recette, :carburant)'
            );
            $requete->execute([
                ':moto' => $moto,
                ':livreur' => $livreur,
                ':trajet' => $trajet,
                ':debut' => $debut,
                ':fin' => $fin,
                ':recette' => (int) $recette,
                ':carburant' => (int) $carburant
            ]);
            Flight::redirect('/TourneeForm');
        }
    }
 
    private function afficher(string $error = ''): void
    {
        $model = new Tournee(Flight::db());
        Flight::render('TourneeForm', [
            'moto' => $model->getMotos(),
            'livreur' => $model->getLivreurs(),
            'trajet' => $model->getTrajets(),
            'error' => $error
        ]);
    }
}
 