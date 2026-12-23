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

<form action="#" method="post">
  <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" class="form-control" id="emprunteur" name="nom_emprunteur" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input type="email" class="form-control" id="email" name="email" required>
  </div>

  <div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select class="form-select" id="equipement" name="equipement" required>
      <option value="">Choisir un équipement</option>
      <option value="VP-001">Vidéoprojecteur</option>
      <option value="PC-002">Ordinateur portable</option>
      <option value="PR-003">Imprimante</option>
    </select>
  </div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label for="date_sortie" class="form-label">Date de sortie</label>
    <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
  </div>

  <div class="col-md-6 mb-3">
    <label for="date_retour" class="form-label">Retour prévu</label>
    <input type="date" class="form-control" id="date_retour" name="date_retour" required>
  </div>
</div>

<div class="mb-3">
  <label for="remarques" class="form-label">Remarques</label>
  <textarea id="remarques" class="form-control" name="remarques" rows="3"></textarea>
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
