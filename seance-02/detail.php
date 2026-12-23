<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
$stmt->execute(['id' => $id]);
$equipement = $stmt->fetch();

$prets = [];
if ($equipement === false) {
    http_response_code(404);
} else {
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
    $stmt->execute(['id' => $id]);
    $prets = $stmt->fetchAll();

    $classe = match ($equipement['etat']) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail équipement | Prêt de matériel</title>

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
                            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">

        <div class="mt-4">
            <a href="liste.php" class="text-decoration-none">
                ← Retour à la liste
            </a>
        </div>

        <?php if ($equipement === false): ?>

            <div class="alert alert-warning my-4">
                Équipement introuvable.
            </div>

        <?php else: ?>

            <div class="card shadow-sm my-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h2 class="card-title mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
                        <span class="badge <?= $classe ?>"><?= e($equipement['etat']) ?></span>
                    </div>

                    <?php if ($equipement['etat'] === 'Disponible'): ?>
                        <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-3">
                            Emprunter
                        </a>
                    <?php endif; ?>

                </div>
            </div>

            <section class="mb-4">
                <h3 class="mb-3">Historique des prêts</h3>

                <ul class="list-group">
                    <?php if (empty($prets)): ?>
                        <li class="list-group-item text-muted">Aucun prêt</li>
                    <?php else: ?>
                        <?php foreach ($prets as $pret): ?>
                            <li class="list-group-item">
                                <?= e($pret['emprunteur']) ?> ·
                                <?= date('d/m/Y', strtotime($pret['date_sortie'])) ?> →
                                <?= date('d/m/Y', strtotime($pret['date_retour_prevue'])) ?>
                                <?php if ($pret['date_retour_effective'] !== null): ?>
                                    <span class="text-muted">(rendu le <?= date('d/m/Y', strtotime($pret['date_retour_effective'])) ?>)</span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning">En cours</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </section>

        <?php endif; ?>

    </main>

    <footer class="text-center text-muted py-3 border-top">
        <p class="mb-0">© 2026 ITUniversity </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>