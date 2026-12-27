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

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');

    if ($q === '') {
        $equipements = connecter()
            ->query('SELECT * FROM equipements ORDER BY reference')
            ->fetchAll();
    } else {
        $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation = :q ORDER BY reference');
        $stmt->execute(['q' => $q]);
        $equipements = $stmt->fetchAll();
    }

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}


