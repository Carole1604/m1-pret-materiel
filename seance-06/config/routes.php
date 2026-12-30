<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('GET /prets/retards', [PretController::class, 'retards']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);


Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});
Flight::map('methodNotFound', function (flight\net\Route $route): void {
    Flight::response()->header('Allow', implode(', ', $route->methods));
    erreur(405, 'Méthode non autorisée pour cette adresse.');
});



// Exception non attrapée : page 500 sans détail technique, détail dans data/erreurs.log
Flight::map('error', function (Throwable $e): void {
    $ligne = sprintf(
        "[%s] %s %s : %s (%s, ligne %d)\n%s\n\n",
        date('Y-m-d H:i:s'),
        Flight::request()->method,
        Flight::request()->url,
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    );
    file_put_contents(RACINE . '/data/erreurs.log', $ligne, FILE_APPEND);

    // Efface ce qui avait déjà été produit avant l'exception (page à moitié rendue),
    // sans fermer le tampon de Flight : sinon les en-têtes partiraient avec un code 200
    if (ob_get_level() > 0) {
        ob_clean();
    }
    Flight::response()->clearBody();

    erreur(500, 'Une erreur interne est survenue. Réessayez plus tard.');
});

