<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $methode = $requete->methode();
        $chemin = $requete->chemin();
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $route, [$classe, $action]]) {
            if (preg_match($this->motif($route), $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            $controleur = new $classe($requete);
            $controleur->$action(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($requete);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }


    private function motif(string $route): string
    {
        return '#^' . preg_replace('#\{[a-z_]+\}#', '(\d+)', $route) . '$#';
    }
}