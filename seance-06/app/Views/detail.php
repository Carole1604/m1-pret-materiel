<div class="mt-4">
    <a href="<?= url('/equipements') ?>" class="text-decoration-none">← Retour à la liste</a>
</div>

<div class="card shadow-sm my-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="card-title mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
            <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </div>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>" class="btn btn-primary mt-3">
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
                        <form method="post" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" class="d-inline ms-2">
                            <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</section>