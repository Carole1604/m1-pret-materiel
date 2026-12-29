# Journal de la séance 5 : Flight PHP

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186 |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 28/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |  |
| **Système et version de Composer et PHP** | Linux Mint 22.1 et PHP 8.3.6 |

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
| 10 min | 1 | Section `autoload` PSR-4 dans `composer.json`, `composer dump-autoload`, suppression de `app/autoload.php`, inclusion de `vendor/autoload.php` dans `public/index.php`, `init.php` et `tests/modeles.php` | `Class "App\Core\Database" not found` : préfixe `App\` associé au dossier `src/` au lieu de `app/` | `"App\\": "app/"` puis `composer dump-autoload` |
| 15 min | 2 | Nouveau `public/index.php` avec `Flight::start()`, trois routes `Flight::route` avec la contrainte `@id:[0-9]+`, fonctions d'aide `chemin_courant()`, `afficher()` et `erreur()`, contrôleurs `Accueil` et `Equipement` sans héritage, recherche lue avec `Flight::request()->query` | Erreur 500 sans détail sur `/equipements/2` à cause de `int $id` | `flight.debug` activé temporairement pour lire le message, puis `string $id` converti avec `(int)` |
|  | 3 |  |  |  |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |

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

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3\. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` |  |  |
| `GET /equipements/2` |  |  |
| `GET /equipements/abc` |  |  |
| `GET /equipements/999` |  |  |
| `POST /prets/nouveau` avec des données invalides |  |  |
| `POST /prets/nouveau` avec des données valides (code de redirection) |  |  |
| `GET /prets/3/retour` (route déclarée en POST seulement) |  |  |
| `php tests/modeles.php` |  |  |

---

## 4\. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :  
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :  
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :  
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `PHP Fatal error: Uncaught Error: Class "App\Core\Database" not found` (init.php, ligne 11) | Dans `composer.json`, le préfixe `App\` était associé au dossier `src/`, qui n'existe plus : les classes sont dans `app/` | `"App\\": "app/"` puis `composer dump-autoload` | Vérifier `vendor/composer/autoload_psr4.php` après chaque modification de `composer.json`, et relancer `composer dump-autoload` |
| `PHP Fatal error: Uncaught Error: Class "App\Core\Database" not found` (init.php, ligne 11) | Dans `composer.json`, le préfixe `App\` était associé au dossier `src/`, qui n'existe plus : les classes sont dans `app/` | `"App\\": "app/"` puis `composer dump-autoload` | Vérifier `vendor/composer/autoload_psr4.php` et relancer `composer dump-autoload` après chaque modification de `composer.json` |
| `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in .../vendor/flightphp/core/flight/core/Dispatcher.php on line 344` (affiché seulement avec `flight.debug`) | Flight transmet les paramètres d'URL en chaînes, et son code est en `strict_types=1` : PHP refuse la conversion automatique | `detail(string $id)` puis `$id = (int) $id;` | Déclarer les paramètres d'URL en `string` avec Flight, et activer `flight.debug` pour lire une erreur 500 | 

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-05/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Apport de Composer à un projet PHP**

**2\. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

**3\. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

**4\. Un comportement de Flight qui a différé de votre routeur de la séance 4**

**5\. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

**6\. Une raison d'utiliser un micro-framework et une raison de s'en passer**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Résultat de l'installation de Docker (pour la séance 6\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-05/` du dépôt public  
- [ ] Captures dans `journal/seance-05/captures/`  
- [ ] Sources placées dans `seance-05/`, commits poussés  
- [ ] Tag `seance-05` créé et poussé