<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/inc/header.php';
?>

    <div class="py-5">
        <h1>Prêt de matériel</h1>
        <p class="lead">Consultez les équipements disponibles et enregistrez un prêt.</p>
        <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
        <a href="formulaire.php" class="btn btn-outline-primary">Nouveau prêt</a>
    </div>

<?php require __DIR__ . '/inc/footer.php'; ?>