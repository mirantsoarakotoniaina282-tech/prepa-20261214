<?php
namespace App\Controller;
use Flight;

class TourneeController
{
    public function showForm(): void
    {
        Flight::render('formulaireTournee');
    }

}
