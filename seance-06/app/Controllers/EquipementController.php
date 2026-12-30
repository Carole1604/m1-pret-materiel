<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));

        afficher('liste', [
            'equipements' => Equipement::tous($q),
            'q'           => $q,
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;

        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            erreur(404, 'Équipement introuvable.');
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['reference'] . ' · ' . $equipement['designation']);
    }
}