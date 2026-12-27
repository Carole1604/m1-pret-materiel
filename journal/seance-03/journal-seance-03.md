# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186  |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 27/12/2026 |
| **Durée réelle** | 2h15min |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | f364447 |
| **Système et version de PHP** | Linux Mint 22.1, PHP 8.3.6 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☑ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Le bloc `match` qui définit les couleurs des états est recopié dans `liste.php`, `detail.php` et `index.php`.
2. Les requêtes SQL sont écrites au début de chaque page, mélangées avec le HTML.
3. La liste des états est écrite à deux endroits (`$compteurs` dans `index.php` et le `CHECK` de `schema.sql`).

Comparaison avec l'état actuel : au début de la séance 3, les trois défauts sont toujours présents, car `seance-03/` est une copie de `seance-02/`. 

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 5 min | Mise en place | Copie de `seance-02` en `seance-03`, création de `public/`, `src/`, `templates/`, déplacement de `css/` dans `public/`, copie du journal | — | — |
| 10 min | 1 | Observation de la requête avec `public/index.php` et `php -S localhost:8000 -t public` sur `/`, `/equipements`, `/equipements/3?q=cam`, `/n-importe-quoi` | Confusion entre chemin et URI, et sur la raison de l'absence de « Not Found » | Le chemin est l'URI sans la partie après `?` ; avec `-t public`, toute adresse inexistante est envoyée à `index.php` | 
| 15 min | 2 | Table des routes avec motifs `(\d+)`, routeur `repartir()` (404/405), actions provisoires, `public/index.php` réduit au chargement et à l'appel du routeur | `erreur()` écrite dans `chemin_courant()` après le `return`, `http_response_code()` avec deux arguments | `erreur()` comme fonction séparée, `http_response_code($code)` puis `echo` du message |
| 20 min | 3 | Migration complète : `helpers.php` (`e`, `classe_etat`, `url`, `vue`, `rediriger`, `erreur`), `layout.php` avec lien actif calculé depuis le chemin, une action et un gabarit par page, formulaire GET/POST sur `/prets/nouveau`, nouvelle route `POST /prets/{id}/retour`, suppression des anciennes pages et de `inc/`, `init.php` adapté | « Not Found » sur les liens (encore en `.php`), `erreur.php` avec un document HTML complet imbriqué dans le layout, variables `$compteurs`/`$total` non calculées | Liens via `url()`, gabarits limités à leur morceau de page, calcul fait dans l'action puis transmis à `vue()` |
| 10 min | 4 | Tests des 9 requêtes du tableau avec `curl` (codes 200, 302, 404, 405, 409) | Cas « prêt déjà rendu » : le prêt n° 3 est en cours dans la base de départ | Envoyer le POST deux fois : le premier rend le prêt, le second teste le refus |
| 10 min | 5 | Expérience : base déplacée dans `public/` et téléchargée via `/pret.sqlite` (200), lecture des e-mails des emprunteurs ; tests de `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` (404) ; base remise dans `data/` | Confusion sur la raison des 404 | Les fichiers sont hors de `public/` : le serveur ne les trouve pas et le routeur répond 404 |
| 15 min | 6 | Défi A : routes écrites sous la forme `/equipements/{id}`, fonction `motif_route()` qui génère le motif régulier, tests de la partie 4 refaits | Échapper les accolades dans la regex | `\{[a-z_]+\}`, car `{}` signifie une répétition en regex |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
- Sans `rtrim`, le chemin de `/equipements/` reste `/equipements/`. Il ne correspond pas au motif `#^/equipements$#`, car `$` exige que le chemin se termine juste après « equipements ». Résultat : « Page introuvable » (404). Avec `rtrim`, la barre finale est retirée, les deux adresses donnent `/equipements` et affichent la même page. Le cas `/` est traité à part : `rtrim` le transformerait en chaîne vide, et l'accueil ne correspondrait plus à aucune route.
- `public/` est la racine du serveur pour que seuls les fichiers de ce dossier soient accessibles depuis le navigateur. Le code (`src/`), les gabarits (`templates/`) et la base (`data/`) sont en dehors : on ne peut pas les appeler ni les télécharger directement, seul `index.php` est exécuté.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
- `...` est l'opérateur de décomposition (*spread*). `$action(...$parametres)` passe chaque case du tableau comme un argument séparé : avec `[3]`, on appelle `action_detail(3)` et non `action_detail([3])`. Le même routeur fonctionne ainsi pour une action sans paramètre (tableau vide) comme pour une action avec un identifiant.
- 404 signifie que l'adresse n'existe pas du tout. 405 signifie que l'adresse existe, mais pas avec cette méthode (par exemple un POST sur `/equipements`, qui n'accepte que GET). Distinguer les deux donne une information exacte au client et aide à trouver l'erreur : ce n'est pas l'adresse qui est fausse, mais la méthode.
- `preg_match` renvoie les captures sous forme de texte (`'3'`). Les convertir avec `intval` dans le routeur garantit que chaque action reçoit un vrai entier, conforme à son type `int $id`. La conversion est écrite une seule fois pour toutes les routes, au lieu d'un `(int)` dans chaque page comme en séance 2.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :
- Un seul fichier PHP est accessible directement depuis le navigateur : `public/index.php`. Tout le reste (`src/`, `templates/`, `init.php`, `data/`) est hors de `public/`, la racine du serveur. En séance 2, les 4 pages, `init.php` et les fichiers de `inc/` pouvaient tous être appelés directement.
- Ce que chaque ancienne page répétait et qui n'est plus écrit qu'une fois :
  - l'inclusion de `inc/db.php` et la connexion → `public/index.php` et `connecter()` (connexion unique grâce à `static`) ;
  - `$titre`, `$pageActive`, `require header.php` et `footer.php` → `vue()` et `layout.php`, le lien actif étant calculé à partir du chemin courant ;
  - le `match` des couleurs d'état → `classe_etat()` ;
  - la lecture et la conversion de l'identifiant `(int) ($_GET['id'] ?? 0)` → le routeur (`intval`) ;
  - `header('Location: …'); exit;` → `rediriger()` ;
  - `http_response_code(404)` et le message d'erreur → `erreur()`.


**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, les mots de passe et les bases de données ne doivent jamais se trouver dans le dossier exposé par le serveur web. Seul `public/` est accessible depuis le navigateur, et il ne contient que le point d'entrée et les fichiers destinés au navigateur (CSS, images). Tout le reste est placé en dehors, où le serveur ne peut pas l'envoyer. Ainsi, même si quelqu'un devine le nom d'un fichier sensible, il obtient une erreur 404 au lieu du fichier.

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200, page d'accueil avec le tableau de bord | Oui : la route `GET #^/$#` existe et appelle `action_accueil()`. |
| `GET /equipements/` | 200, liste des équipements | Oui : `chemin_courant()` retire la barre finale avec `rtrim`, le chemin devient `/equipements` et correspond à la route de la liste. |
| `GET /equipements/3?q=x` | 200, fiche RP-003 | Oui : `parse_url(..., PHP_URL_PATH)` ne garde que le chemin `/equipements/3`. Le paramètre `q=x` est ignoré, car `action_detail()` ne l'utilise pas. |
| `GET /equipements/999` | 404, page « Équipement introuvable » dans la mise en page | Oui : la route existe et `action_detail(999)` est appelée, mais l'équipement n'est pas en base, donc l'action appelle `erreur(404, ...)`. |
| `GET /equipements/abc` | 404, page « Page introuvable » | Oui : le motif `(\d+)` n'accepte que des chiffres. Aucune route ne correspond au chemin, donc le routeur répond 404 sans appeler d'action. |
| `POST /equipements` | 405, page « Méthode non autorisée pour cette adresse » | Oui : le chemin `/equipements` existe, mais seulement en GET. Le routeur a trouvé le chemin (`$chemin_connu = true`) sans trouver la méthode, donc il répond 405. |
| `GET /prets/3/retour` | 405, page « Méthode non autorisée pour cette adresse » | Oui : la route du retour n'existe qu'en POST, car enregistrer un retour modifie la base. Un simple lien ou un préchargement du navigateur ne peut donc pas rendre un prêt. |
| `POST /prets/3/retour` (prêt déjà rendu) | 1er envoi : 302 vers `/equipements/2`. 2e envoi : 409, page « Ce prêt a déjà été rendu » | Oui : la requête est correcte, mais elle est en conflit avec l'état du prêt (`date_retour_effective` déjà remplie). Le code 409 Conflict décrit ce cas, plutôt qu'un 404 (le prêt existe) ou un 405 (la méthode est la bonne). |
| `GET /index.php` | 404, page « Page introuvable » | Oui : le serveur exécute bien `public/index.php`, mais le chemin reçu est `/index.php`, et aucune route ne lui correspond. L'application n'expose que des adresses sans `.php`. Le défi D proposerait plutôt une redirection 301 vers `/`. |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` répond **200** et le navigateur télécharge directement le fichier `pret.sqlite`. Avec `curl`, on obtient le même fichier. En l'ouvrant avec PDO, on lit le nom et l'adresse e-mail de tous les emprunteurs (Rakoto, Rasoa, Hery…). Le serveur a envoyé le fichier tel quel, sans passer par `index.php` ni par aucune vérification.

- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : **404** pour les trois. Ces fichiers sont en dehors de `public/`, la racine du serveur. Le serveur ne les trouve pas dans `public/`, il transmet donc la requête à `public/index.php`, et le routeur répond 404 car aucune route ne correspond. Les fichiers ne sont ni exécutés ni téléchargés.

- **Explication du risque** : n'importe qui, sans compétence technique, peut télécharger toute la base en devinant simplement le nom du fichier. Il obtient les données personnelles de tous les emprunteurs (noms et e-mails), et dans une vraie application il pourrait aussi y trouver des mots de passe. Il n'a pas besoin d'injection SQL ni de faille dans le code : l'erreur vient uniquement de l'emplacement du fichier.

- **Règle d'architecture retenue** : seul ce qui doit être envoyé au navigateur va dans `public/` (le point d'entrée `index.php`, le CSS, les images, le JavaScript). Tout le reste reste en dehors : le code (`src/`), les gabarits (`templates/`), la configuration, les mots de passe et la base de données (`data/`).

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Mise en place et partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : création de l'arborescence et observation de la requête avec `public/index.php` (10 min)
- **Prompt envoyé** : vérification de l'arborescence et de mes observations, puis demande du code de `config.php` et `db.php`
- **Réponse retenue (résumé)** : le chemin est l'URI sans les paramètres ; avec `-t public`, toute adresse inexistante est envoyée à `index.php` ; constantes `RACINE`, `DB_FILE`, `NOM_APPLICATION` ; connexion unique avec une variable `static`
- **Réponse rejetée ou modifiée, avec la raison** : mes explications « le chemin, c'est le numéro 3 » et « c'est `parse_url` qui évite le Not Found » étaient fausses, je les ai corrigées
- **Vérification effectuée (documentation, test, relecture du code)** : `connecter() === connecter()` renvoie `true` et la base contient 4 équipements
- **Apprentissage (une phrase, avec vos mots)** : une variable `static` garde sa valeur d'un appel à l'autre, ce qui permet de n'ouvrir qu'une connexion.

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : trous du routeur complétés seule (`preg_match`, `intval`, 405, 404), début de `erreur()` et des actions
- **Prompt envoyé** : vérification, puis demande des fichiers `routes.php`, `helpers.php`, `actions.php` et `index.php`
- **Réponse retenue (résumé)** : motif `(\d+)`, `erreur()` comme fonction séparée de type `never`, 6 actions provisoires, `index.php` réduit au chargement et à l'appel de `repartir()`
- **Réponse rejetée ou modifiée, avec la raison** : mon `erreur()` était placé dans `chemin_courant()` après le `return` (code jamais exécuté), il a été déplacé
- **Vérification effectuée (documentation, test, relecture du code)** : 6 adresses dans le navigateur, `curl -i -X POST` pour vérifier le 405
- **Apprentissage (une phrase, avec vos mots)** : le routeur distingue une adresse inconnue (404) d'une méthode non prévue pour une adresse connue (405).

### Échange n° 3

- **Partie / niveau** : Partie 3, étapes A et B (helpers, layout, erreur, accueil), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : `layout.php` copié depuis `header.php` et `footer.php`, `erreur.php` et première action de l'accueil, qui donnaient « Not Found »
- **Prompt envoyé** : demande de vérification et des versions finales
- **Réponse retenue (résumé)** : `helpers.php` complet (`vue()` avec `extract`, `ob_start` et `ob_get_clean`), liens avec `url()`, lien actif avec `chemin_courant()` et `str_starts_with`, gabarit d'erreur limité à son bloc, calcul de l'accueil dans l'action. Usage limite pour le niveau 2 (fichiers fournis), je le signale.
- **Réponse rejetée ou modifiée, avec la raison** : aucune, chaque fichier a été relu
- **Vérification effectuée (documentation, test, relecture du code)** : accueil identique à la séance 2, 404 affichée dans la mise en page, code HTTP vérifié avec `curl`
- **Apprentissage (une phrase, avec vos mots)** : un gabarit ne contient que son morceau de page, `vue()` l'insère dans le layout grâce à la mise en tampon.

### Échange n° 4

- **Partie / niveau** : Partie 3, étapes C à G (liste, détail, formulaire, retour, nettoyage), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : gabarit de la liste copié avec `url()` sur le formulaire de recherche
- **Prompt envoyé** : demande des versions finales des actions et gabarits
- **Réponse retenue (résumé)** : une action et un gabarit par page, `erreur(404)` dans l'action détail, fonction commune `afficher_formulaire()` pour le GET et le POST, validations de la séance 2 conservées, nouvelle route de retour en transaction avec 409 si le prêt est déjà rendu. Usage limite pour le niveau 2, je le signale.
- **Réponse rejetée ou modifiée, avec la raison** : j'ai corrigé moi-même `erreur.php`, qui contenait encore un document HTML complet
- **Vérification effectuée (documentation, test, relecture du code)** : chaque route testée après sa migration, aucune adresse `.php` dans le code source, prêt et retour testés, `init.php` relancé après la suppression des anciens fichiers
- **Apprentissage (une phrase, avec vos mots)** : c'est le routeur qui sépare le GET et le POST d'une même adresse, il n'y a plus besoin de tester `REQUEST_METHOD` dans la page.

### Échange n° 5

- **Partie / niveau** : Parties 4 et 5, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : les 9 tests `curl` et l'expérience de la base dans `public/` faits seule
- **Prompt envoyé** : demande des commandes, puis des justifications du tableau et de la rédaction de l'expérience
- **Réponse retenue (résumé)** : justification de chaque code (dont 409 pour un prêt déjà rendu et 404 pour `/index.php`), explication des 404 sur `src/`, `templates/` et `data/`
- **Réponse rejetée ou modifiée, avec la raison** : je pensais que les fichiers étaient dans `public/` ; c'est l'inverse, ils sont en dehors, d'où le 404
- **Vérification effectuée (documentation, test, relecture du code)** : codes obtenus avec `curl`, base téléchargée puis lue avec PDO, base remise dans `data/` et `git status` vérifié
- **Apprentissage (une phrase, avec vos mots)** : un fichier placé dans `public/` est envoyé tel quel à n'importe qui, sans passer par le code.

### Échange n° 6

- **Partie / niveau** : Partie 6, défi A, niveau 3
- **Essai seul avant le prompt (durée, résultat)** : choix du défi A
- **Prompt envoyé** : demande d'un brouillon pour générer les motifs à partir des routes
- **Réponse retenue (résumé)** : fonction `motif_route()` avec `preg_replace('#\{[a-z_]+\}#', '(\d+)', ...)`, routes réécrites sous la forme `/equipements/{id}`
- **Réponse rejetée ou modifiée, avec la raison** : aucune, chaque choix est justifié en section 7
- **Vérification effectuée (documentation, test, relecture du code)** : motifs générés comparés à ceux écrits à la main, tests de la partie 4 refaits avec les mêmes codes
- **Apprentissage (une phrase, avec vos mots)** : une petite fonction peut générer les regex, ce qui rend les routes lisibles et évite les oublis de `^` ou `$`.

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `Not Found` sur les liens du menu (layout) | Les liens pointaient encore vers `index.php`, `liste.php`, `formulaire.php`, qui n'existent pas dans `public/` et ne correspondent à aucune route | Tous les liens passent par `url()` (`url('/equipements')`, etc.) | Ne plus écrire aucune adresse `.php`, vérifier avec Ctrl+U |
| Aucun message : la page 404 contenait deux `<html>` et un `<title>Document` (templates/erreur.php) | Le gabarit d'erreur contenait un document HTML complet, inséré dans le `<main>` du layout | Gabarit réduit au seul bloc d'alerte | Un gabarit ne contient que son morceau de page, le `<html>` est uniquement dans `layout.php` |
| Aucun message, détecté en relecture : `erreur()` jamais exécutée (src/helpers.php, ligne 6) | Code écrit dans `chemin_courant()` après le `return`, et `http_response_code()` appelé avec deux arguments | `erreur()` écrite comme une fonction séparée, `http_response_code($code)` puis affichage du message | Tout ce qui suit un `return` n'est jamais exécuté |
---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** : A, routes à paramètres nommés
- **Démarche suivie** :
  - Les routes sont écrites sous forme lisible (`/equipements/{id}`) dans `src/routes.php`, sans expression régulière.
  - Une fonction `motif_route()` dans `src/router.php` construit le motif : `preg_replace` remplace chaque `{nom}` par `(\d+)`, puis on ajoute `#^` et `$#`.
  - Les accolades sont échappées (`\{ \}`) dans la regex, car `{}` y signifie une répétition.
  - Seules deux lignes de `repartir()` ont changé : la 404, la 405, l'`intval` et l'opérateur `...` sont conservés.
  - Vérification : les motifs générés sont identiques à ceux écrits à la main, et les tests de la partie 4 donnent les mêmes codes.
- **Résultat** : la table des routes se lit comme la liste des adresses de l'application. Ajouter une route ne demande plus d'écrire de regex, donc il n'y a plus de risque d'oublier `^` ou `$`.
- **Limites constatées** :
  - Tous les paramètres sont des nombres (`\d+`) : une route comme `/categories/{nom}` avec du texte ne fonctionnerait pas sans modifier `motif_route()`.
  - Le nom entre accolades (`id`) n'est pas utilisé : les paramètres sont passés à l'action dans l'ordre, pas par leur nom.
  - Le motif est reconstruit à chaque route et à chaque requête. Ce n'est pas gênant pour 6 routes, mais un vrai framework le mettrait en cache.
  ![Page 404 dans la mise en page](captures/404.png)
  ![Fiche équipement avec le bouton de retour](captures/equipement2.png)

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

Le point d'entrée unique est un seul fichier PHP (`public/index.php`) qui reçoit toutes les requêtes et décide quelle action exécuter. Il résout le problème de la séance 2, où chaque page PHP était accessible directement et devait répéter certains codes, comme la connexion à la base de données et les inclusions des gabarits.

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

Parce qu'il contient uniquement les fichiers accessibles depuis le navigateur. Cela permet de protéger le code source, les fichiers de configuration et la base de données contre les accès directs.

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

`$_SERVER['REQUEST_URI']` contient l'adresse demandée par le navigateur, avec le chemin et éventuellement les paramètres de requête. On utilise `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` pour récupérer uniquement le chemin, sans les paramètres.
Exemple : `/equipements/3?q=cam` devient `/equipements/3`.

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

- 404 : la page ou le chemin demandé n'existe pas.
- 405 : le chemin existe, mais la méthode HTTP utilisée (GET ou POST, par exemple) n'est pas autorisée pour cette adresse.

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

- `ob_start()` démarre la mise en mémoire tampon pour capturer le contenu HTML généré par le gabarit.
- `ob_get_clean()` récupère ce contenu HTML et vide la mémoire tampon.

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

1. Les fonctions globales peuvent provoquer des conflits de noms et rendre le code difficile à organiser et à maintenir.
2. Le SQL directement dans les actions mélange la logique métier et l'accès aux données, ce qui rend le code plus difficile à tester et à modifier.

---

## 9\. Bilan

- **Une notion maintenant claire** :  ob_start() et ob_get_clean() et le fait d'utiliser public 
- **Une notion encore floue** :  Le fonctionnement complet de vue() 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  50%
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\.Les actions sont des fonctions globales. Il n'y a aucun regroupement, et il y a un risque de conflits de noms  2\.Le SQL est écrit au milieu des actions. Les requêtes sur les équipements et les prêts sont dispersées dans actions.php, au lieu d'être rangées au même endroit. 3\.La validation est mélangée au reste. action_enregistrer() lit $_POST, valide, enregistre et redirige, tout dans une seule longue fonction. 
- **Question à poser en début de séance 4** :
Quel est l'intérêt des classes et des objets par rapport à nos fonctions globales ? 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☑ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☑ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☑ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☑ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/captures/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé