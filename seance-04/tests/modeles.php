<?php
// Base temporaire : la vraie base data/pret.sqlite n'est jamais touchée
define('DB_FILE', sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite');

require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if ($condition) {
        echo "OK     $message\n";
    } else {
        echo "ÉCHEC  $message\n";
        $echecs++;
    }
}

// Un prêt valide, réutilisé et modifié dans plusieurs vérifications
$valide = [
    'nom_emprunteur' => 'Test',
    'email'          => 'test@example.com',
    'equipement'     => 3,
    'date_sortie'    => '2026-12-28',
    'date_retour'    => '2026-12-30',
    'remarques'      => '',
];

// --- Equipement ---
verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie les 4 équipements');
$cameras = Equipement::tous('Caméra');
verifier(count($cameras) === 1 && $cameras[0]['reference'] === 'CA-007', "tous('Caméra') ne renvoie que CA-007");
verifier(Equipement::trouver(1)['reference'] === 'VP-001', 'trouver(1) renvoie VP-001');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie les 2 équipements disponibles');

// --- Pret::valider ---
verifier(Pret::valider($valide) === [], 'valider() accepte un prêt valide');
verifier(isset(Pret::valider(['email' => 'abc'] + $valide)['email']), 'valider() refuse un e-mail invalide');
verifier(isset(Pret::valider(['equipement' => 2] + $valide)['equipement']), 'valider() refuse un équipement déjà prêté');
// --- Pret::valider ---
verifier(Pret::valider($valide) === [], 'valider() accepte un prêt valide');
verifier(isset(Pret::valider(['email' => 'abc'] + $valide)['email']), 'valider() refuse un e-mail invalide');
verifier(isset(Pret::valider(['equipement' => 2] + $valide)['equipement']), 'valider() refuse un équipement déjà prêté');
verifier(Pret::valider(['date_retour' => '2027-01-11'] + $valide) === [], 'valider() accepte un prêt de 14 jours exactement');
verifier(isset(Pret::valider(['date_retour' => '2027-01-12'] + $valide)['date_retour']), 'valider() refuse un prêt de 15 jours');

// --- Pret::enregistrer ---
// --- Pret::enregistrer ---
Pret::enregistrer($valide);
verifier(Equipement::trouver(3)['etat'] === 'Prêté', "enregistrer() passe l'équipement à « Prêté »");
verifier(count(Pret::deEquipement(3)) === 1, "enregistrer() ajoute le prêt dans l'historique");

// --- Pret::enRetard (prêt n° 3 de Hery : retour prévu le 2026-12-20, non rendu) ---
$retards = Pret::enRetard('2026-12-28');
verifier(count($retards) === 1 && $retards[0]['emprunteur'] === 'Hery', 'enRetard() trouve le prêt de Hery au 28/12/2026');
verifier($retards[0]['jours_retard'] === 8, 'enRetard() calcule 8 jours de retard');
verifier(Pret::enRetard('2026-12-20') === [], "enRetard() ne compte pas un prêt dont le retour est prévu aujourd'hui");

// --- Pret::rendre (prêt n° 3 : Hery, sur l'équipement n° 2) ---
verifier(Pret::rendre(3) === true, 'rendre() accepte un prêt en cours');
verifier(Equipement::trouver(2)['etat'] === 'Disponible', "rendre() remet l'équipement à « Disponible »");
verifier(Pret::trouver(3)['date_retour_effective'] !== null, 'rendre() renseigne la date de retour effective');
verifier(Pret::rendre(3) === false, 'rendre() refuse un prêt déjà rendu');

verifier(Pret::enRetard('2026-12-28') === [], 'enRetard() ne compte plus un prêt rendu');

// Nettoyage et code de sortie
unlink(DB_FILE);
echo $echecs === 0 ? "\nTous les tests sont réussis.\n" : "\n$echecs test(s) en échec.\n";
exit($echecs > 0 ? 1 : 0);