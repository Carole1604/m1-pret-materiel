<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'nom_emprunteur' => '',
            'email'          => '',
            'equipement'     => (int) $this->requete->get('equipement'),
            'date_sortie'    => '',
            'date_retour'    => '',
            'remarques'      => '',
        ], []);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'nom_emprunteur' => $this->requete->post('nom_emprunteur'),
            'email'          => $this->requete->post('email'),
            'equipement'     => (int) $this->requete->post('equipement'),
            'date_sortie'    => $this->requete->post('date_sortie'),
            'date_retour'    => $this->requete->post('date_retour'),
            'remarques'      => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $this->rediriger('/equipements/' . $valeurs['equipement']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if ($pret === false) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if (!Pret::rendre($id)) {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
        }

        $this->rediriger('/equipements/' . (int) $pret['equipement_id']);
    }

        public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }
 
    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $this->vue('formulaire', [
            'disponibles' => Equipement::disponibles(),
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }
}