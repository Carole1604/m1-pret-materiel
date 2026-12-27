<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
    http_response_code(404, 'Page introuvable.');
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    echo $message;
    exit;
}