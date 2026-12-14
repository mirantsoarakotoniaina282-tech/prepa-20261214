<?php
use App\Controller\TourneeController;

// Publiques
Flight::route('GET /',   [TourneeController::class, 'showForm']);

// Protégées (connexion requise)
// Flight::group('', function () {
//     Flight::route('GET /',                      [EtudiantController::class, 'index']);
//     Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
// }, [new AuthMiddleware()]);
