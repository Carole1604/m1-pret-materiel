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


function action_detail(int $id): void
{
    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
    $stmt->execute(['id' => $id]);
    $prets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $prets,
    ], $equipement['reference'] . ' · ' . $equipement['designation']);
}

// Affiche le formulaire de prêt (utilisé par le GET et par le POST en cas d'erreur)
function afficher_formulaire(array $valeurs, array $erreurs): void
{
    $disponibles = connecter()
        ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();

    vue('formulaire', [
        'disponibles' => $disponibles,
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
    ], 'Nouveau prêt');
}

function action_formulaire(): void
{
    afficher_formulaire([
        'nom_emprunteur' => '',
        'email'          => '',
        'equipement'     => (int) ($_GET['equipement'] ?? 0),
        'date_sortie'    => '',
        'date_retour'    => '',
        'remarques'      => '',
    ], []);
}

function action_enregistrer(): void
{
    $valeurs = [
        'nom_emprunteur' => trim($_POST['nom_emprunteur'] ?? ''),
        'email'          => trim($_POST['email'] ?? ''),
        'equipement'     => (int) ($_POST['equipement'] ?? 0),
        'date_sortie'    => trim($_POST['date_sortie'] ?? ''),
        'date_retour'    => trim($_POST['date_retour'] ?? ''),
        'remarques'      => trim($_POST['remarques'] ?? ''),
    ];
    $erreurs = [];

    if ($valeurs['nom_emprunteur'] === '') {
        $erreurs['nom_emprunteur'] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($valeurs['email'] === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
    }

    if ($valeurs['date_sortie'] === '') {
        $erreurs['date_sortie'] = "La date de sortie est obligatoire.";
    }
    if ($valeurs['date_retour'] === '') {
        $erreurs['date_retour'] = "La date de retour est obligatoire.";
    }
    if ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== ''
        && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs['date_retour'] = "Le retour prévu ne peut pas être antérieur à la date de sortie.";
    }

    $pdo = connecter();
    $stmt = $pdo->prepare("SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'");
    $stmt->execute(['id' => $valeurs['equipement']]);
    if ($stmt->fetch() === false) {
        $erreurs['equipement'] = "Veuillez choisir un équipement disponible.";
    }

    if (!empty($erreurs)) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
        );
        $stmt->execute([
            'equipement_id'      => $valeurs['equipement'],
            'emprunteur'         => $valeurs['nom_emprunteur'],
            'email'              => $valeurs['email'],
            'date_sortie'        => $valeurs['date_sortie'],
            'date_retour_prevue' => $valeurs['date_retour'],
            'remarques'          => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
        $stmt->execute(['id' => $valeurs['equipement']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $valeurs['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id');
        $stmt->execute(['date' => date('Y-m-d'), 'id' => $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $stmt->execute(['id' => $pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}