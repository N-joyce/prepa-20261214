<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';

Flight::set('flight.handle_errors', false); // temporaire : affiche les erreurs
Flight::set('flight.views.path', $config['views_path']);

Flight::register('db', PDO::class, [$config['db_dsn']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

require __DIR__ . '/../app/config/routes.php';

Flight::start();