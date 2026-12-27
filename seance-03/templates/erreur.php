<div class="alert alert-warning my-4">
    <h1 class="h4">Erreur <?= (int) $code ?></h1>
    <p class="mb-2"><?= e($message) ?></p>
    <a href="<?= url('/') ?>">Retour à l'accueil</a>
</div>