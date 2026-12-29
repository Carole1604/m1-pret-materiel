# Journal de la séance 5 : Flight PHP

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186 |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 29/12/2026 |
| **Durée réelle** | 2h00 |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | c96bddf |
| **Système et version de Composer et PHP** | Linux Mint 22.1 Composer 2.9.2, PHP 8.3.6 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☑ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☑ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☑ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4\.

Les trois éléments de code écrits à la main notés à la fin de la séance 4 :

1. Le routeur (`App\Core\Router`) : table des routes, paramètres `{id}`, réponses 404 et 405.
2. La lecture de la requête (`App\Core\Request`) : méthode, chemin, paramètres GET et POST nettoyés.
3. Le rendu des vues (`Controller::vue()`) avec `extract`, `ob_start` et la mise en page, ainsi que le chargeur automatique (`app/autoload.php`), que Composer peut générer.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 15 min | 1 | Section `autoload` PSR-4 dans `composer.json`, `composer dump-autoload`, suppression de `app/autoload.php`, inclusion de `vendor/autoload.php` dans `public/index.php`, `init.php` et `tests/modeles.php` | `Class "App\Core\Database" not found` : préfixe `App\` associé au dossier `src/` au lieu de `app/` | `"App\\": "app/"` puis `composer dump-autoload` |
| 20 min | 2 | Nouveau `public/index.php` avec `Flight::start()`, trois routes `Flight::route` avec la contrainte `@id:[0-9]+`, fonctions d'aide `chemin_courant()`, `afficher()` et `erreur()`, contrôleurs `Accueil` et `Equipement` sans héritage, recherche lue avec `Flight::request()->query` | Erreur 500 sans détail sur `/equipements/2` à cause de `int $id` | `flight.debug` activé temporairement pour lire le message, puis `string $id` converti avec `(int)` |
| 20 min | 3 | Sept routes Flight (les six de la séance 4 et `/prets/retards`), `PretController` sans héritage avec `Flight::request()->query` et `->data`, `Flight::redirect()`, pages 404 et 405 dans la mise en page avec `Flight::map('notFound')` et `Flight::map('methodNotFound')`, suppression de `Router`, `Request` et `Controller` | Page 404 de Flight en anglais, sans la mise en page ; message 405 en texte brut | `Flight::map` qui appelle ma fonction `erreur()` |
| 15 min | 4 | Tableau de comparaison séance 4 / séance 5 : environ 115 lignes supprimées (`Router`, `Request`, `Controller`, `autoload.php`) pour environ 25 ajoutées | Estimer le nombre de lignes | Comptage avec `wc -l` sur les fichiers de la séance 4 |
| 15 min | 5 | Lecture de `Route.php` et `Engine.php` : construction de la regex, décision 404/405, code 303 ; tests avec `curl -i` | L'en-tête `Allow` avait disparu du 405 | Ajout de l'en-tête dans `Flight::map('methodNotFound')` |
| 20 min | 6 | Défi C : `Flight::map('error')` qui enregistre le détail de l'exception dans `data/erreurs.log` et affiche une page 500 dans la mise en page, `data/*.log` ajouté au `.gitignore`, test avec une route temporaire puis avec la base rendue illisible | La page 500 était renvoyée avec le code 200 | `ob_clean()` au lieu de `ob_end_clean()` |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :
- `composer.lock` contient la liste exacte de toutes les dépendances installées, avec leur version précise (ici `flightphp/core` en `v3.19.6`), l'adresse de leur source et une empreinte de contrôle. `composer.json` n'indique qu'une contrainte (`^3.19`, c'est-à-dire « 3.19 ou plus, mais moins que 4.0 »). On versionne `composer.lock` pour que toute personne qui récupère le projet installe exactement les mêmes versions : sans lui, un camarade pourrait obtenir une version plus récente de Flight, au comportement différent.
- `composer install` lit `composer.lock` et installe exactement les versions qui y sont notées (sans le modifier). `composer update` cherche les versions les plus récentes autorisées par `composer.json`, les installe, puis réécrit `composer.lock`. On utilise `install` pour récupérer un projet, et `update` seulement quand on décide volontairement de mettre à jour les dépendances.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :
- **Qui crée l'objet contrôleur ?** C'est Flight, et non mon code : il n'y a aucun `new AccueilController` dans l'application. La route reçoit seulement le nom de la classe et de la méthode (`[EquipementController::class, 'detail']`). Quand la route correspond, Flight crée lui-même l'objet, puis appelle la méthode. On le voit dans la trace de l'erreur : c'est `flight\core\Dispatcher->execute()` (Dispatcher.php, ligne 344) qui appelle `EquipementController->detail()`. En séance 4, c'était mon `Router` qui faisait `new $classe($requete)`.

- **Que se passe-t-il avec `int $id` ?** La page `/equipements/2` affiche « 500 Internal Server Error ». Avec `flight.debug` activé, le message exact est :
  `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in .../vendor/flightphp/core/flight/core/Dispatcher.php on line 344`
  **Explication** : Flight transmet les paramètres d'URL tels qu'ils apparaissent dans l'adresse, c'est-à-dire sous forme de chaîne (`"2"`), sans les convertir. Le fichier `Dispatcher.php` de Flight commence par `declare(strict_types=1)` : en mode strict, PHP refuse de convertir automatiquement `"2"` en entier, et lève une `TypeError`. En séance 4, mon routeur convertissait les paramètres avec `intval` avant d'appeler l'action, donc `int $id` fonctionnait.
  **Correction** : la méthode reçoit `string $id` et le convertit elle-même avec `$id = (int) $id;`, comme le demande le cahier des charges.
  Par défaut, Flight n'affiche aucun détail de l'erreur (seulement « 500 Internal Server Error »), pour ne pas montrer d'informations techniques aux visiteurs. Il faut activer temporairement `Flight::set('flight.debug', true);` pour voir le message.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight prend en charge toute la « mécanique HTTP » que j'avais écrite à la main en séance 4 : la lecture de la requête (méthode, chemin, paramètres GET et POST), la correspondance des routes avec leurs paramètres et contraintes, les réponses 404 et 405, les redirections et le rendu des vues. Composer remplace en plus mon chargeur de classes. Environ 115 lignes de code de séance 4 ont disparu.

Restent à ma charge tout ce qui est propre à l'application : les **modèles** et l'accès aux données (`Database`, `Equipement`, `Pret`, inchangés), la **validation** et les **règles de gestion** (`Pret::valider()`, la durée de 14 jours, les retards), les **gabarits** HTML et la mise en page, et de petites fonctions d'aide (`afficher()`, `erreur()`, `e()`, `url()`). Je dois aussi faire moi-même certaines choses que mon code faisait automatiquement : convertir les identifiants en entiers, nettoyer les champs avec `trim`, et personnaliser les pages 404 et 405.

> Réponse :

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
| :---- | :---- | :---- | :---- |
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` (`parse_url`, `rtrim`) | Lus par Flight dans `Flight::start()` ; `Flight::request()->url` pour le lien actif | ~10 |
| Correspondance des routes | `Router::repartir()` : boucle sur la table, `preg_match` | `Flight::route('GET /equipements', ...)` | ~25 |
| Paramètres d'URL | `motif()` (`{id}` → `(\d+)`), `array_shift`, `intval` | `@id:[0-9]+` ; reçus en chaîne, convertis par le contrôleur avec `(int)` | ~5 (et 1 ligne `(int)` ajoutée par méthode) |
| Lecture de GET et POST | `Request::get()`, `post()`, `nettoyer()` | `Flight::request()->query` et `->data` ; le `trim` est maintenant écrit dans les contrôleurs | ~15 (mais le nettoyage est à refaire à chaque champ) |
| Rendu des vues | `Controller::vue()` : `extract`, `ob_start`, `ob_get_clean`, `require` | `Flight::render($vue, $donnees, 'contenu')` puis `Flight::render('layout')`, dans ma fonction `afficher()` | ~8 |
| Réponses 404 et 405 | `$chemin_connu` dans le routeur, `Controller::erreur()` publique | Décidées par Flight ; `Flight::map('notFound')` et `Flight::map('methodNotFound')` pour garder ma mise en page | ~5 (la fonction `erreur()` reste à écrire) |
| Redirection | `Controller::rediriger()` : `header('Location')` et `exit` (code 302) | `Flight::redirect()` (code 303 par défaut) | ~4 |
| Chargement des classes | `app/autoload.php` avec `spl_autoload_register` | `vendor/autoload.php` généré par Composer, section `psr-4` de `composer.json` | ~11 | 


**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :
- **Différences de comportement avec mon routeur de la séance 4** :
  - **La casse est ignorée** : Flight ajoute l'option `i` à son expression régulière (Route.php, ligne 167). `/EQUIPEMENTS` répond 200 avec Flight, alors qu'il répondait 404 en séance 4.
  - **La barre finale est acceptée par Flight lui-même** : la regex se termine par `/?` (ligne 165), alors qu'en séance 4 c'est ma fonction `chemin()` qui la retirait avec `rtrim`.
  - **Les paramètres sont transmis en chaînes** : mon routeur appliquait `intval` à toutes les captures ; Flight passe la valeur telle qu'elle est dans l'adresse, d'où l'erreur `int $id`.
  - **Les redirections utilisent 303 au lieu de 302**.
  - **Le 405 ajoute un en-tête `Allow: POST, OPTIONS`** avec les méthodes autorisées (Allow: POST, OPTIONS), ce que mon routeur ne faisait pas.
  - **Les erreurs sont cachées par défaut** : une exception donne une page « 500 Internal Server Error » sans détail, sauf si `flight.debug` est activé.
- **Ce qu'apporte la lecture du code source par rapport à la documentation** : la documentation explique comment utiliser Flight, mais pas tous les détails. Le code source montre exactement ce qui se passe et pourquoi : les paramètres ne sont pas convertis, la comparaison ignore la casse, le code de redirection par défaut est 303, et la condition précise qui distingue un 404 d'un 405. C'est la seule source totalement fiable pour comprendre un comportement inattendu, puisque c'est le code qui s'exécute réellement.

---

## 3\. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200, accueil avec le tableau de bord | Oui, comme en séance 4 |
| `GET /equipements/2` | 200, fiche PC-014 avec le prêt de Hery « En cours » | Oui, après correction de `int $id` en `string $id` |
| `GET /equipements/abc` | 404, « Page introuvable » dans la mise en page ![Page 404 ](captures/erreur-404.png) | Oui : `abc` ne respecte pas la contrainte `[0-9]+`, aucune route ne correspond, et `Flight::map('notFound')` affiche ma page d'erreur | 
| `GET /equipements/999` | 404, « Équipement introuvable » dans la mise en page | Oui : la route correspond, mais le modèle ne trouve pas l'équipement et le contrôleur appelle `erreur(404, ...)` |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire réaffiché avec la liste des erreurs et les valeurs saisies | Oui : `Pret::valider()` est inchangé |
| `POST /prets/nouveau` avec des données valides (code de redirection) | **303** vers `/equipements/3` | Oui, mais différent de la séance 4, qui renvoyait **302** : `Flight::redirect()` utilise 303 par défaut |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, « Méthode non autorisée » dans la mise en page | Oui, grâce à `Flight::map('methodNotFound')` ; sans lui, Flight affiche un texte brut « Method Not Allowed. Allowed Methods are: POST, OPTIONS » |
| `php tests/modeles.php` | 20 vérifications réussies, code de sortie 0 | Oui : les modèles de la séance 4 n'ont pas été modifiés |

---

## 4\. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, méthode `matchUrl()` (ligne 105), dans le `preg_replace_callback('#@([\w]+)(:([^/\(\)]*))?#', ...)` des lignes 151 à 162. Chaque `@nom:motif` est remplacé par un groupe nommé `(?P<nom>motif)` : `@id:[0-9]+` devient `(?P<id>[0-9]+)`. Sans contrainte (`@id` seul), Flight utilise `(?P<id>[^/\?]+)`, c'est-à-dire « tout sauf `/` et `?` ». La regex complète est testée ligne 167 avec `preg_match('#^' . $regex . '(?:\?[\s\S]*)?$#i', ...)`.

- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : `405 Method Not Allowed`. C'est décidé dans `vendor/flightphp/core/flight/Engine.php`, lignes 698 à 705 : si aucune route n'a été exécutée, Flight regarde la dernière route essayée (`$router->executedRoute`). Si son adresse correspond (`matchUrl` vrai) mais pas sa méthode (`matchMethod` faux), il appelle `methodNotFound()` (405), sinon `notFound()` (404). La méthode par défaut `_methodNotFound()` (ligne 912) ajoute aussi l'en-tête `Allow: POST, OPTIONS` avec les méthodes autorisées, puis appelle `halt(405, ...)`.

- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Flight utilise **303 See Other** : `Engine.php`, ligne 928, `public function _redirect(string $url, int $code = 303)`, puis `->status($code)->header('Location', $url)`. En séance 4, `header('Location: ...')` sans code donnait **302 Found** : c'est le code que PHP ajoute automatiquement. Le 303 est plus précis après un POST : il demande explicitement au navigateur de faire un **GET** sur la nouvelle adresse, alors que le 302 laissait historiquement ce point ambigu.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Mise en place et partie 1 (Composer, PSR-4), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : `composer init` et `composer require` lancés seule, section `autoload` écrite avec `"App\\": "src/"`, d'où l'erreur `Class "App\Core\Database" not found`
- **Prompt envoyé** : demande de vérification de l'erreur
- **Réponse retenue (résumé)** : le préfixe doit pointer vers `app/`, il faut relancer `composer dump-autoload` et vérifier `vendor/composer/autoload_psr4.php` ; explications sur `composer.lock`, `install` et `update`
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : `php init.php` et `php tests/modeles.php` (20 tests réussis), plus aucune référence à `app/autoload.php`
- **Apprentissage (une phrase, avec vos mots)** : Composer génère un chargeur PSR-4 à partir de `composer.json`, mais il faut le régénérer après chaque modification.

### Échange n° 2

- **Partie / niveau** : Partie 2 (première route Flight), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : aucun essai écrit
- **Prompt envoyé** : demande du code de `index.php`, des routes, des fonctions d'aide et des deux premiers contrôleurs
- **Réponse retenue (résumé)** : `Flight::start()`, contrainte `@id:[0-9]+`, `Flight::request()->query`, fonctions `afficher()` (avec `Flight::render(..., 'contenu')`), `erreur()` et `chemin_courant()`, contrôleurs sans héritage. Usage au-delà du niveau 1 (fichiers fournis), je le signale.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : erreur 500 observée avec `int $id`, message exact lu en activant `flight.debug`, puis correction en `string $id`
- **Apprentissage (une phrase, avec vos mots)** : Flight transmet les paramètres d'URL en chaînes et cache les erreurs par défaut.

### Échange n° 3

- **Partie / niveau** : Partie 3 (migration des contrôleurs et des vues), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : aucun essai écrit
- **Prompt envoyé** : demande de la version finale des routes et de `PretController`
- **Réponse retenue (résumé)** : sept routes Flight, `Flight::request()->data` pour le formulaire, `Flight::redirect()`, `Flight::map('notFound')` et `Flight::map('methodNotFound')` pour garder la mise en page, suppression de `Router`, `Request` et `Controller`. Usage limite pour le niveau 2, je le signale.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : parcours complet dans le navigateur, codes HTTP avec `curl`, aucun `$_GET`, `$_POST` ni `$_SERVER` dans les contrôleurs, modèles identiques à la séance 4
- **Apprentissage (une phrase, avec vos mots)** : Flight remplace la mécanique HTTP, mais les modèles et la validation restent les miens, sans aucun changement.


### Échange n° 4

- **Partie / niveau** : Partie 6, défi C (page d'erreur générale), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : choix du défi C
- **Prompt envoyé** : demande d'un brouillon
- **Réponse retenue (résumé)** : `Flight::map('error')` avec enregistrement dans `data/erreurs.log`, page 500 via `erreur()`, `ob_clean()` pour effacer la page à moitié rendue, `data/*.log` dans `.gitignore`, route de test temporaire
- **Réponse rejetée ou modifiée, avec la raison** : la première version utilisait `ob_end_clean()`, qui renvoyait la page 500 avec le code 200 ; remplacée par `ob_clean()`
- **Vérification effectuée (documentation, test, relecture du code)** : `curl -i` sur la route de test et avec la base rendue illisible (`chmod 000`), contenu de `data/erreurs.log`, `git check-ignore`, route de test supprimée ensuite
- **Apprentissage (une phrase, avec vos mots)** : une page d'erreur doit montrer un message simple au visiteur et garder le détail technique dans un journal privé.

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `PHP Fatal error: Uncaught Error: Class "App\Core\Database" not found` (init.php, ligne 11) | Dans `composer.json`, le préfixe `App\` était associé au dossier `src/`, qui n'existe plus : les classes sont dans `app/` | `"App\\": "app/"` puis `composer dump-autoload` | Vérifier `vendor/composer/autoload_psr4.php` et relancer `composer dump-autoload` après chaque modification de `composer.json` |
| `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in .../vendor/flightphp/core/flight/core/Dispatcher.php on line 344` (affiché seulement avec `flight.debug`) | Flight transmet les paramètres d'URL en chaînes, et son code est en `strict_types=1` : PHP refuse la conversion automatique | `detail(string $id)` puis `$id = (int) $id;` | Déclarer les paramètres d'URL en `string` avec Flight, et activer `flight.debug` pour lire une erreur 500 |
| Aucun message : la réponse 405 n'a plus d'en-tête `Allow` (config/routes.php) | `Flight::map('methodNotFound')` remplace la méthode `_methodNotFound()` de Flight, qui ajoutait cet en-tête (Engine.php, ligne 914) | La fonction reçoit la route et ajoute `Allow` avec `implode(', ', $route->methods)` | Lire le code de la méthode qu'on remplace avant de la redéfinir |
| Aucun message : la page 500 était renvoyée avec le code 200 (config/routes.php, `Flight::map('error')`) | `ob_end_clean()` fermait le tampon ouvert par Flight : la page partait directement au navigateur avec les en-têtes par défaut (200), avant que le code 500 ne soit fixé | `ob_clean()`, qui vide le tampon sans le fermer | Vérifier le code HTTP avec `curl -i`, et pas seulement l'affichage |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** : C, page d'erreur générale
- **Démarche suivie** :
  - `Flight::map('error', function (Throwable $e) {...})` dans `config/routes.php` : remplace la méthode `_error()` de Flight (Engine.php, ligne 714), appelée pour toute exception non attrapée.
  - **Journal** : chaque erreur est ajoutée à `data/erreurs.log` (`FILE_APPEND`) avec la date, la méthode, l'adresse, le message, le fichier, la ligne et la trace. Le fichier est dans `data/`, hors de `public/` (règle de la séance 3), et ignoré par git (`data/*.log`), car il contient des informations techniques.
  - **Page pour le visiteur** : `erreur(500, 'Une erreur interne est survenue...')`, la même fonction que pour les 404 et 405, donc la même mise en page, et aucun détail technique.
  - **Page à moitié rendue** : `ob_clean()` vide ce qui avait été affiché avant l'exception, puis `clearBody()`.
  - **Test** : une route temporaire `/test/erreur` qui affiche un début de page puis lance une `RuntimeException`, supprimée après vérification ; et une vraie erreur provoquée en rendant la base illisible (`chmod 000`).
- **Résultat** : code 500, page « Erreur 500 » dans la mise en page, aucun détail technique ni morceau de page ; le détail est enregistré dans `data/erreurs.log` (dont `SQLSTATE[HY000] [14] unable to open database file` pour la base illisible). Les autres routes gardent leurs codes. ![Page 500 dans la mise en page](captures/erreur-500.png)
- **Limites constatées** :
  - Le fichier `erreurs.log` grossit sans limite : il faudrait le faire tourner (un fichier par jour) ou le vider régulièrement.
  - Si l'affichage de la page d'erreur échoue lui-même (par exemple si `layout.php` est cassé), il n'y a pas de solution de secours.
  - Une bibliothèque de journalisation comme Monolog (installable avec Composer) gérerait les niveaux, la rotation et les formats.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Apport de Composer à un projet PHP**

Composer est un gestionnaire de dépendances PHP. Il permet d'installer, de mettre à jour et de gérer automatiquement les bibliothèques nécessaires à un projet.

**2\. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

- `composer.lock` : permet de conserver les versions exactes des dépendances, pour que tous les développeurs utilisent les mêmes versions.
- `vendor/` : contient les bibliothèques installées automatiquement par Composer. Il est inutile de le versionner, car il peut être recréé avec `composer install`.

**3\. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

Flight associe une URL et une méthode HTTP à une fonction de rappel (*callback*) qui appelle la méthode correspondante du contrôleur.

Cela signifie que lorsque l'utilisateur accède à `/materiels` avec GET, Flight appelle la méthode `index` du contrôleur `MaterielController`.

**4\. Un comportement de Flight qui a différé de votre routeur de la séance 4**

Flight gère automatiquement la correspondance entre les routes et les requêtes HTTP, tandis que notre routeur fait maison nécessitait de gérer nous-mêmes certains mécanismes de correspondance et de distribution des requêtes.

**5\. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

- Les modèles et les règles de gestion des données.
- Les contrôleurs et les traitements propres à l'application.

Flight facilite le routage, mais ne développe pas la logique métier à notre place.

**6\. Une raison d'utiliser un micro-framework et une raison de s'en passer**

- Raison de l'utiliser : il permet de gagner du temps grâce à des fonctionnalités déjà prêtes, comme le routage.
- Raison de s'en passer : pour un petit projet, on peut préférer un routeur fait maison, afin de mieux comprendre le fonctionnement interne et de garder le contrôle sur le code.


---

## 9\. Bilan

- **Une notion maintenant claire** : le rôle de Composer : `composer.json` décrit les dépendances, `composer.lock` fixe les versions exactes, et `vendor/` se reconstruit avec `composer install` ; ainsi que le chargement automatique PSR-4 généré par Composer.
- **Une notion encore floue** : le fonctionnement interne de Flight : comment il choisit entre 404 et 405, et la mise en tampon de la réponse (pourquoi `ob_end_clean()` faisait passer la page 500 en code 200).
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : (choisis-en une toi-même, par exemple dans `config/routes.php`, le bloc `Flight::map('error')`, ou « aucune »)
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker était déjà installé : `docker --version` affiche `Docker version 29.1.3, build f52814d`.
  2. `docker run hello-world` a téléchargé l'image `hello-world:latest` depuis Docker Hub, puis a affiché « Hello from Docker! This message shows that your installation appears to be working correctly. »
  3. Aucune erreur : pas besoin de `sudo`, le démon Docker est accessible depuis mon compte utilisateur (Linux Mint 22.1).
- **Question à poser en début de séance 6** : Comment exécuter notre application PHP et sa base de données dans des conteneurs Docker, et que devient le fichier SQLite dans ce cas ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☑ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☑ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☑ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☑ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☑ |

---

## 10\. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-05/` du dépôt public  
- [x] Captures dans `journal/seance-05/captures/`  
- [ ] Sources placées dans `seance-05/`, commits poussés  
- [ ] Tag `seance-05` créé et poussé