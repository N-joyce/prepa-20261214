<?php
namespace App\Controllers;
 
use App\Models\Journal;
use Flight;
 
class JournalController
{
    public function index(): void
    {
        $jour = (string) Flight::request()->query->jour;
        $model = new Journal(Flight::db());
        Flight::render('Journal', [
            'lignes' => $model->findAll($jour),
            'jour' => $jour
        ]);
    }
}
 