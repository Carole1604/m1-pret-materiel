<div class="py-5">
    <h1><?= e(NOM_APPLICATION) ?></h1>
    <p class="lead">Consultez les équipements disponibles et enregistrez un prêt.</p>
    <a href="<?= url('/equipements') ?>" class="btn btn-primary">Voir les équipements</a>
    <a href="<?= url('/prets/nouveau') ?>" class="btn btn-outline-primary">Nouveau prêt</a>
</div>

<h2 class="mb-3">Tableau de bord</h2>
<p class="text-muted"><?= (int) $total ?> équipement(s) au total</p>

<div class="row g-3 mb-4">
  <?php foreach ($compteurs as $etat => $nb): ?>
    <div class="col-md-4">
      <div class="card text-center <?= classe_etat($etat) ?>">
        <div class="card-body">
          <p class="display-5 mb-0"><?= (int) $nb ?></p>
          <p class="mb-0"><?= e($etat) ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>