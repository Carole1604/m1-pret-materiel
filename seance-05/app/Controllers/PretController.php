<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'nom_emprunteur' => '',
            'email'          => '',
            'equipement'     => (int) (Flight::request()->query->equipement ?? 0),
            'date_sortie'    => '',
            'date_retour'    => '',
            'remarques'      => '',
        ], []);
    }

    public function enregistrer(): void
    {
        $data = Flight::request()->data;
        $valeurs = [
            'nom_emprunteur' => trim((string) ($data->nom_emprunteur ?? '')),
            'email'          => trim((string) ($data->email ?? '')),
            'equipement'     => (int) ($data->equipement ?? 0),
            'date_sortie'    => trim((string) ($data->date_sortie ?? '')),
            'date_retour'    => trim((string) ($data->date_retour ?? '')),
            'remarques'      => trim((string) ($data->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect(url('/equipements/' . $valeurs['equipement']));
    }

    public function retour(string $id): void
    {
        $id = (int) $id;

        $pret = Pret::trouver($id);
        if ($pret === false) {
            erreur(404, 'Prêt introuvable.');
        }
        if (!Pret::rendre($id)) {
            erreur(409, 'Ce prêt a déjà été rendu.');
        }

        Flight::redirect(url('/equipements/' . (int) $pret['equipement_id']));
    }

    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        afficher('formulaire', [
            'disponibles' => Equipement::disponibles(),
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }
}