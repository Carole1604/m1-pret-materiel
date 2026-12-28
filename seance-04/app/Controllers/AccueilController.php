<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $compteurs = Equipement::decompte();

        $this->vue('accueil', [
            'compteurs' => $compteurs,
            'total'     => array_sum($compteurs),
        ], 'Accueil');
    }
}