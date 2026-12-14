<?php
namespace App\Controllers;
 
use App\Models\Salaire;
use Flight;
 
class SalaireController
{
    public function index(): void
    {
        $model = new Salaire(Flight::db());
        Flight::render('Salaire', ['salaires' => $model->findAll()]);
    }
}
 