<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}


function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}


function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}


function afficher(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'chemin' => chemin_courant()]);
}

function erreur(int $code, string $message): never
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    Flight::response()->status($code)->write(ob_get_clean());
    Flight::stop();
    exit;
}