<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$q = trim($_GET['q'] ?? '');

if ($q === '') {
    $sql = 'SELECT * FROM equipements ORDER BY reference';
    $equipements = $pdo->query($sql)->fetchAll();
} else {
    $sql = 'SELECT * FROM equipements WHERE designation = :q ORDER BY reference';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['q' => $q]);
    $equipements = $stmt->fetchAll();
}

$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <h2>Équipements</h2> 
    <form method="get" class="row g-2 mb-3">
      <div class="col-auto">
        <input type="text" name="q" class="form-control" placeholder="Désignation"
              value="<?= e($q) ?>">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <pre class="bg-light p-2"><?= e($sql) ?></pre>
      </div>
    </form>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th>Action</th>
        </tr>
      </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4" class="text-center text-muted">Aucun équipement</td>
            </tr>
          <?php else: ?>
            <?php foreach ($equipements as $eq): ?>
              <?php
              $classe = match ($eq['etat']) {
                  'Disponible' => 'text-bg-success',
                  'Prêté'      => 'text-bg-warning',
                  'En panne'   => 'text-bg-danger',
                  default      => 'text-bg-secondary',
              };
              ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge <?= $classe ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>

    </table>
    </div>

<?php require __DIR__ . '/inc/footer.php'; ?>

