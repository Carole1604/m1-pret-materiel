<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$parEtat = $pdo->query('SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat')
               ->fetchAll(PDO::FETCH_KEY_PAIR);

$compteurs = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
foreach ($parEtat as $etat => $nb) {
    $compteurs[$etat] = (int) $nb;
}
$total = array_sum($compteurs);

$titre = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/inc/header.php';
?>

    <div class="py-5">
        <h1>Prêt de matériel</h1>
        <p class="lead">Consultez les équipements disponibles et enregistrez un prêt.</p>
        <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
        <a href="formulaire.php" class="btn btn-outline-primary">Nouveau prêt</a>
    </div>

        <h2 class="mb-3">Tableau de bord</h2>
    <p class="text-muted"><?= $total ?> équipement(s) au total</p>

    <div class="row g-3 mb-4">
      <?php foreach ($compteurs as $etat => $nb): ?>
        <?php
        $classe = match ($etat) {
            'Disponible' => 'text-bg-success',
            'Prêté'      => 'text-bg-warning',
            'En panne'   => 'text-bg-danger',
            default      => 'text-bg-secondary',
        };
        ?>
        <div class="col-md-4">
          <div class="card text-center <?= $classe ?>">
            <div class="card-body">
              <p class="display-5 mb-0"><?= $nb ?></p>
              <p class="mb-0"><?= e($etat) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

<?php require __DIR__ . '/inc/footer.php'; ?>