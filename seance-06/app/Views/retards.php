<h2 class="my-4">Prêts en retard</h2>

<?php if (empty($prets)): ?>
    <div class="alert alert-success">Aucun prêt en retard.</div>
<?php else: ?>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Équipement</th>
          <th>Emprunteur</th>
          <th>Retour prévu</th>
          <th>Retard</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($prets as $pret): ?>
          <tr>
            <td><?= e($pret['reference']) ?> · <?= e($pret['designation']) ?></td>
            <td><?= e($pret['emprunteur']) ?> <span class="text-muted">(<?= e($pret['email']) ?>)</span></td>
            <td><?= date('d/m/Y', strtotime($pret['date_retour_prevue'])) ?></td>
            <td><span class="badge text-bg-danger"><?= (int) $pret['jours_retard'] ?> jour(s)</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $pret['equipement_id']) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
<?php endif; ?>