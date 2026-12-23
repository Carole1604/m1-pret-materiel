<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$disponibles = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
$equipementChoisi = (int) ($_GET['equipement'] ?? 0);
$erreurs = [];
$valeurs = [
    'nom_emprunteur' => '',
    'email' => '',
    'equipement' => $equipementChoisi,
    'date_sortie' => '',
    'date_retour' => '',
    'remarques' => ''
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs['nom_emprunteur'] = trim($_POST['nom_emprunteur'] ?? '');
    $valeurs['email']          = trim($_POST['email'] ?? '');
    $valeurs['equipement']     = (int) ($_POST['equipement'] ?? 0);
    $valeurs['date_sortie']    = trim($_POST['date_sortie'] ?? '');
    $valeurs['date_retour']    = trim($_POST['date_retour'] ?? '');
    $valeurs['remarques']      = trim($_POST['remarques'] ?? '');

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

    $stmt = $pdo->prepare("SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'");
    $stmt->execute(['id' => $valeurs['equipement']]);
    if ($stmt->fetch() === false) {
        $erreurs['equipement'] = "Veuillez choisir un équipement disponible.";
    }

    if (empty($erreurs)) {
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

        header('Location: detail.php?id=' . $valeurs['equipement']);
        exit;
    }

}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire de nouveau prêt </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">Prêt de matériel</a>

      <button class="navbar-toggler" type="button"
              data-bs-toggle="collapse"
              data-bs-target="#menuNavigation"
              aria-controls="menuNavigation"
              aria-expanded="false"
              aria-label="Ouvrir la navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuNavigation">
       <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link" href="index.php">Accueil</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="liste.php">Équipements</a>
        </li>

        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
        </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

  <main class="container">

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

<form novalidate action="" method="post">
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

</main>

<footer class="text-center text-muted py-3 border-top">
    <p class="mb-0">© 2026 ITUniversity </p>
</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
