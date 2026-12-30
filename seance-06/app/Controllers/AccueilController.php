<?php
namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        $compteurs = Equipement::decompte();

        afficher('accueil', [
            'compteurs' => $compteurs,
            'total'     => array_sum($compteurs),
        ], 'Accueil');
    }
}