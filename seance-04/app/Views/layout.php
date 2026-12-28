
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>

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
            <a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>" href="<?= url('/') ?>">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>" href="<?= url('/equipements') ?>">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $chemin === '/prets/retards' ? 'active' : '' ?>" href="<?= url('/prets/retards') ?>">Retards</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<main class="container">
<?= $contenu ?>
</main>

<footer class="text-center text-muted py-3 border-top">
    <p class="mb-0">© 2026 ITUniversity</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>