<?php
function action_accueil(): void
{
    $parEtat = connecter()
        ->query('SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat')
        ->fetchAll(PDO::FETCH_KEY_PAIR);

    $compteurs = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
    foreach ($parEtat as $etat => $nb) {
        $compteurs[$etat] = (int) $nb;
    }

    vue('accueil', [
        'compteurs' => $compteurs,
        'total'     => array_sum($compteurs),
    ], 'Accueil');
}

// --- Actions provisoires, migrées dans les étapes suivantes ---

function action_liste(): void
{
    echo 'action_liste';
}

function action_detail(int $id): void
{
    echo "action_detail, id = $id";
}

function action_formulaire(): void
{
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_enregistrer';
}

function action_retour(int $id): void
{
    echo "action_retour, id = $id";
}