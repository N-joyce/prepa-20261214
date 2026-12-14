<?php
namespace App\Controllers;
 
use App\Models\Benefice;
use Flight;
 
class BeneficeController
{
    public function index(): void
    {
        $model = new Benefice(Flight::db());
        Flight::render('benefices', [
            'parMoto' => $model->parMoto(),
            'parJour' => $model->parJour(),
            'meilleures' => $model->meilleuresTournees()
        ]);
    }
}
 