<?php
use App\Controllers\TourneeController;
use App\Controllers\JournalController;
use App\Controllers\BeneficeController;
use App\Controllers\MotoController;

use App\Controllers\SalaireController;


Flight::route('GET /',             [TourneeController::class, 'showTourneeForm']);
Flight::route('GET /TourneeForm',  [TourneeController::class, 'showTourneeForm']);
Flight::route('POST /TourneeForm', [TourneeController::class, 'tourneeForm']);
Flight::route('GET /Journal', [JournalController::class, 'index']);
Flight::route('GET /Benefice', [BeneficeController::class, 'index']);
Flight::route('GET /Motos', [MotoController::class, 'index']);
Flight::route('POST /pannes', [MotoController::class, 'ajouterPanne']);

Flight::route('GET /Salaire', [SalaireController::class, 'index']);