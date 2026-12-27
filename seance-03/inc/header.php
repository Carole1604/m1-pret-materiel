<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="<?= url('/') ?>">Prêt de matériel</a>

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
            <a class="nav-link <?= $chemin === 'accueil' ? 'active' : '' ?>" href="<?= url('/') ?>">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $chemin === 'liste' ? 'active' : '' ?>" href="<?= url('/equipements') ?>">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $chemin === 'formulaire' ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
<main class="container">
