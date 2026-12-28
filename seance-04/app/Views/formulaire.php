<h2>Nouveau prêt</h2>

<?php if (!empty($erreurs)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($erreurs as $message): ?>
        <li><?= e($message) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form novalidate action="<?= url('/prets/nouveau') ?>" method="post">
  <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" class="form-control <?= isset($erreurs['nom_emprunteur']) ? 'is-invalid' : '' ?>"
           id="emprunteur" name="nom_emprunteur"
           value="<?= e($valeurs['nom_emprunteur']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input type="email" class="form-control <?= isset($erreurs['email']) ? 'is-invalid' : '' ?>"
           id="email" name="email"
           value="<?= e($valeurs['email']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select class="form-select <?= isset($erreurs['equipement']) ? 'is-invalid' : '' ?>"
            id="equipement" name="equipement" required>
      <option value="">Choisir un équipement</option>
      <?php foreach ($disponibles as $eq): ?>
        <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $valeurs['equipement'] ? 'selected' : '' ?>>
          <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="date_sortie" class="form-label">Date de sortie</label>
      <input type="date" class="form-control <?= isset($erreurs['date_sortie']) ? 'is-invalid' : '' ?>"
             id="date_sortie" name="date_sortie"
             value="<?= e($valeurs['date_sortie']) ?>" required>
    </div>

    <div class="col-md-6 mb-3">
      <label for="date_retour" class="form-label">Retour prévu</label>
      <input type="date" class="form-control <?= isset($erreurs['date_retour']) ? 'is-invalid' : '' ?>"
             id="date_retour" name="date_retour"
             value="<?= e($valeurs['date_retour']) ?>" required>
    </div>
  </div>

  <div class="mb-3">
    <label for="remarques" class="form-label">Remarques</label>
    <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>
