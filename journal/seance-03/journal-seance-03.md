# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186  |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 27/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |  |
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
| 10 min | 1 | Observation de la requête avec `public/index.php` et `php -S localhost:8000 -t public` sur `/`, `/equipements`, `/equipements/3?q=cam`, `/n-importe-quoi` | Confusion entre chemin et URI, et sur la raison de l'absence de « Not Found » | Le chemin est l'URI sans la partie après `?` ; avec `-t public`, toute adresse inexistante est envoyée à `index.php` | 
| 15 min | 2 | Table des routes avec motifs `(\d+)`, routeur `repartir()` (404/405), actions provisoires, `public/index.php` réduit au chargement et à l'appel du routeur | `erreur()` écrite dans `chemin_courant()` après le `return`, `http_response_code()` avec deux arguments | `erreur()` comme fonction séparée, `http_response_code($code)` puis `echo` du message |
| 20 min | 3 | Migration complète : `helpers.php` (`e`, `classe_etat`, `url`, `vue`, `rediriger`, `erreur`), `layout.php` avec lien actif calculé depuis le chemin, une action et un gabarit par page, formulaire GET/POST sur `/prets/nouveau`, nouvelle route `POST /prets/{id}/retour`, suppression des anciennes pages et de `inc/`, `init.php` adapté | « Not Found » sur les liens (encore en `.php`), `erreur.php` avec un document HTML complet imbriqué dans le layout, variables `$compteurs`/`$total` non calculées | Liens via `url()`, gabarits limités à leur morceau de page, calcul fait dans l'action puis transmis à `vue()` |
| 10 min | 4 | Tests des 9 requêtes du tableau avec `curl` (codes 200, 302, 404, 405, 409) | Cas « prêt déjà rendu » : le prêt n° 3 est en cours dans la base de départ | Envoyer le POST deux fois : le premier rend le prêt, le second teste le refus |
| 10 min | 5 | Expérience : base déplacée dans `public/` et téléchargée via `/pret.sqlite` (200), lecture des e-mails des emprunteurs ; tests de `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` (404) ; base remise dans `data/` | Confusion sur la raison des 404 | Les fichiers sont hors de `public/` : le serveur ne les trouve pas et le routeur répond 404 |
|  | 6 |  |  |  |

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
|  |  |  |  |

---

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

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-03/` du dépôt public  
- [ ] Captures dans `journal/seance-03/captures/`  
- [ ] Sources placées dans `seance-03/`, commits poussés  
- [ ] Tag `seance-03` créé et poussé