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
$titre = $equipement === false
    ? 'Équipement introuvable'
    : $equipement['reference'] . ' · ' . $equipement['designation'];
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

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
        
<?php require __DIR__ . '/inc/footer.php'; ?>