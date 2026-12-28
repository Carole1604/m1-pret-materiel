# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186 |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 28/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** |  |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Linux Mint 22.1 et PHP 8.3.6 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☑ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☑ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

Mes trois limites notées à la fin de la séance 3, et ce que la séance 4 en fait :

1. Les actions sont des fonctions globales, sans regroupement, avec un risque de conflits de noms → **traitée** : elles deviennent des méthodes de classes contrôleurs, rangées dans des espaces de noms (`App\Controllers`).
2. Le SQL est écrit au milieu des actions → **traitée** : toutes les requêtes passent dans les modèles (`App\Models\Equipement`, `App\Models\Pret`).
3. La validation est mélangée au reste dans `action_enregistrer()` → **traitée** : elle passe dans `Pret::valider()`.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10 min | 1 | Classe `Database` (connexion dans une propriété statique), modèle `Equipement` : `trouver`, `tous`, `disponibles`, `estDisponible`, `decompte`, avec les requêtes déplacées depuis `actions.php` ; `init.php` adapté | Nom de méthode `get()` différent de l'appel `connexion()`, `init.php` cassé après le déplacement de `config.php` | Méthode renommée, `require` mis à jour |
| 15 min | 2 | Chargeur automatique `spl_autoload_register`, `app/helpers.php` (`e`, `classe_etat`, `url`), nouveau `public/index.php`, test avec `essai.php` | Espace au début du préfixe `' App\\'` | Préfixe corrigé, test du chargement et du fichier mal nommé |
| 40 min | 3 | Classes `Request`, `Controller` (vue, rediriger, erreur), `Router` (avec les routes `{id}` du défi A de la séance 3), table des routes au format `[Classe::class, 'méthode']`, contrôleurs `Accueil`, `Equipement`, `Pret`, modèle `Pret` (`trouver`, `deEquipement`, `valider`, `enregistrer`, `rendre`), suppression de `src/` et `templates/` | Le layout appelait `chemin_courant()`, qui n'existe plus ; classes globales `PDO` et `PDOException` introuvables dans un espace de noms | `$chemin` fourni par `Controller::vue()` ; `use PDO;` et `use PDOException;` |
| 20 min | 4 | Script `tests/modeles.php` : base temporaire créée avec `schema.sql`, fonction `verifier()`, 14 vérifications sur `Equipement` et `Pret`, suppression de la base temporaire, code de sortie 1 en cas d'échec | `const DB_FILE` dans `config.php` empêchait de définir une base temporaire avant d'inclure la configuration | `define()` dans un `if (!defined('DB_FILE'))` |
| 20 min | 5 | Règle des 14 jours dans `Pret::valider()` (constante `DUREE_MAX_JOURS`), 2 vérifications ajoutées, audit des dépendances avec `grep` | Test des 14 jours en échec car placé après `enregistrer()` ; la 3ᵉ commande `grep` ne pouvait rien détecter | Tests de `valider()` regroupés avant `enregistrer()` ; commande `grep` entre apostrophes |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static devant une méthode : on l'appelle sur la classe (Equipement::trouver(3)), sans créer d'objet avec new. La connexion est conservée dans une propriété statique car elle appartient à la classe, donc elle est partagée par tous les appels pendant la requête. La connexion n'est ouverte qu'une fois, comme le static de connecter() en séance 3. self:: et $this-> : self:: désigne la classe (propriétés et méthodes static). $this-> désigne l'objet en cours, et n'existe que dans une méthode non statique. 

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :
- PHP appelle la fonction du chargeur au moment où une classe est utilisée pour la première fois sans avoir été chargée : appel d'une méthode statique, `new`, etc. Dans mon test avec `essai.php`, elle a été appelée deux fois, dans cet ordre : `App\Models\Equipement` (appel de `Equipement::tous()`), puis `App\Core\Database` (utilisée à l'intérieur de `tous()`). Les classes ne sont donc chargées que si elles servent, et une seule fois.
- Si le nom du fichier ne correspond pas au nom de la classe (`Equipements.php` au lieu de `Equipement.php`), le chargeur construit le chemin `app/Models/Equipement.php`, ne le trouve pas (`is_file` renvoie `false`) et ne charge rien. PHP s'arrête alors avec : `PHP Fatal error: Uncaught Error: Class "App\Models\Equipement" not found in .../essai.php:7`. La convention « une classe = un fichier du même nom, dans le dossier de son espace de noms » doit être respectée exactement, majuscules comprises.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :
- La méthode `erreur()` du contrôleur de base est publique, car elle doit pouvoir être appelée depuis l'extérieur de la classe : pour une 404 ou une 405, aucune action n'est appelée, c'est le routeur qui crée un `Controller` et appelle `erreur()`. Une méthode `protected` ne serait utilisable que dans les contrôleurs eux-mêmes.
- Regrouper la validation dans le modèle (`Pret::valider()`) permet d'écrire les règles de gestion à un seul endroit, indépendamment de la façon dont les données arrivent (formulaire, API, import). Le contrôleur reste court : il lit la requête, appelle `valider()`, puis choisit d'afficher les erreurs ou de rediriger. Les règles deviennent aussi testables sans navigateur (partie 4), et une nouvelle règle ne touche qu'un seul fichier (partie 5). 

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Le script `tests/modeles.php` ne teste que les modèles, car ce sont de simples méthodes qui reçoivent des valeurs et renvoient des données. Plusieurs parties restent impossibles à tester ainsi :
- **les contrôleurs** : ils ont besoin d'une vraie requête HTTP (`$_SERVER`, `$_GET`, `$_POST`), ils affichent du HTML et ils terminent souvent par `header()` puis `exit`, ce qui arrêterait le script de test ;
- **les vues** : elles produisent du HTML, qu'il faudrait analyser pour vérifier ce qui est affiché ;
- **le routeur et `Request`** : ils lisent les variables du serveur (méthode, adresse demandée), qui n'existent pas en ligne de commande ;
- **le rendu dans le navigateur** : la mise en page, le style, le menu mobile de Bootstrap.


**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La règle des 14 jours n'a demandé de modifier qu'un seul fichier de l'application, `app/Models/Pret.php` (une constante et un bloc dans `valider()`), plus `tests/modeles.php` pour la tester. En séance 2, il aurait aussi fallu modifier un seul fichier, `formulaire.php`, mais la règle aurait été mélangée au SQL, à la lecture de `$_POST` et au HTML, sans possibilité de la tester sans navigateur. Avec le MVC, on sait exactement où se trouvent les règles de gestion, et on peut vérifier automatiquement qu'elles fonctionnent.
---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies | 16 vérifications écrites (14 + 2 pour la règle des 14 jours), 16 réussies, code de sortie 0. Avec une erreur volontaire : 1 échec et code de sortie 1 | Oui : au moins 8 demandées, la vraie base n'est pas modifiée |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne | Oui : contrôleurs et vues n'accèdent pas à la base |
| `grep -rnE "echo\|<html\|<div" app/Models` | Aucune ligne | Oui : les modèles ne produisent pas de HTML |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` | Aucune ligne, mais la commande ne trouve rien non plus dans `Request.php`, qui contient pourtant `$_GET` : entre guillemets doubles, `\$` devient `$` (fin de ligne en regex). Commande corrigée : `grep -rnE '\$_(GET\|POST)' app/Models app/Views`, qui détecte bien `Request.php` et n'affiche rien pour les modèles et les vues | Oui, avec la commande corrigée : seule `Request` lit la requête |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | `/`, `/equipements/`, `/equipements/3?q=x` : 200 ; `/equipements/999`, `/equipements/abc`, `/index.php` : 404 ; `POST /equipements`, `GET /prets/3/retour` : 405 ; prêt valide et retour : 302 ; second retour : 409 | Oui : mêmes adresses et mêmes codes qu'en séance 3 |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : constante `Pret::DUREE_MAX_JOURS = 14` et nouveau bloc dans `Pret::valider()`, qui calcule l'écart entre les deux dates avec `DateTimeImmutable::diff()` et ajoute l'erreur « Un prêt ne peut pas dépasser 14 jours ». **Un seul fichier de l'application modifié : `app/Models/Pret.php`**, plus `tests/modeles.php` pour deux nouvelles vérifications (14 jours acceptés, 15 refusés). Le contrôleur et la vue n'ont pas changé : la vue affiche déjà toutes les erreurs renvoyées par `valider()`.
- **Même modification dans la séance 2 : fichiers concernés** : `seance-02/formulaire.php`, le seul fichier qui contenait la validation. Le nombre de fichiers aurait donc été le même, mais la règle aurait été ajoutée au milieu d'un fichier de près de 200 lignes qui mélange la lecture de `$_POST`, le SQL, la transaction, la redirection et le HTML. Elle n'aurait pas pu être testée sans navigateur, et toute autre page qui crée un prêt aurait dû recopier la règle.
- **Conclusion sur la séparation des responsabilités** : la règle se trouve à l'endroit où l'on s'attend à la trouver (le modèle `Pret`), elle s'applique partout où un prêt est validé, elle est vérifiée par un test automatique, et la modification n'a touché ni le contrôleur ni la vue. Le gain n'est pas le nombre de fichiers, mais la certitude de l'endroit à modifier et la possibilité de le tester.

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
| `Call to undefined method App\Core\Database::connexion()` (détectée en relecture) | Méthode nommée `get()` alors que le modèle appelle `Database::connexion()` | Méthode renommée `connexion()` | Vérifier que le nom de la méthode correspond aux appels |
| `PHP Fatal error: Uncaught Error: Failed opening required '.../seance-04/src/config.php'` (init.php, ligne 2) | `config.php` déplacé dans `config/`, mais `init.php` le cherchait encore dans `src/` | `require __DIR__ . '/config/config.php'` | Après un déplacement de fichier, chercher tous ses `require` |
| Aucun message prévisible : le chargeur ne chargeait aucune classe (app/autoload.php, ligne 3) | Espace au début du préfixe `' App\\'`, donc `str_starts_with` renvoyait toujours `false` | `'App\\'` sans espace | Se méfier des espaces invisibles dans les chaînes |
| Risque de `Warning: Constant DB_FILE already defined` (config/config.php, ligne 3) | `DB_FILE` était défini avec `const`, impossible à rendre conditionnel, alors que le test doit le définir avant | `if (!defined('DB_FILE')) { define(...); }` | Prévoir dès le départ ce qu'un test doit pouvoir remplacer |
| `ÉCHEC  valider() accepte un prêt de 14 jours exactement` (tests/modeles.php, ligne 55) | Le test était placé après `Pret::enregistrer($valide)`, qui avait déjà emprunté l'équipement n° 3 : `valider()` refusait l'équipement, pas la durée | Tests de la règle des 14 jours déplacés avec les autres tests de `valider()`, avant `enregistrer()` | Les tests partagent la même base : tester les règles avant les opérations qui modifient les données |
| `ÉCHEC  valider() accepte un prêt de 14 jours exactement` (tests/modeles.php, ligne 55) | Le test était placé après `Pret::enregistrer($valide)`, qui avait déjà emprunté l'équipement n° 3 : `valider()` refusait l'équipement, pas la durée | Tests de la règle déplacés avec les autres tests de `valider()`, avant `enregistrer()` | Tester les règles avant les opérations qui modifient la base partagée |
| Aucun message : `grep -rnE "\$_GET\|\$_POST"` n'affiche rien, même sur `Request.php` | Entre guillemets doubles, `\$` devient `$`, qui signifie « fin de ligne » en expression régulière | `grep -rnE '\$_(GET\|POST)'` entre apostrophes | Vérifier qu'un contrôle sait détecter un cas connu avant de faire confiance à un résultat vide |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** : B, prêts en retard
- **Démarche suivie** :
  - **Modèle** : `Pret::enRetard()` contient toute la règle « en retard » : prêt non rendu (`date_retour_effective IS NULL`) et date de retour prévue strictement avant aujourd'hui. Un prêt dont le retour est prévu aujourd'hui n'est pas encore en retard.
  - **Jointure** `JOIN equipements` : la page affiche la référence et la désignation, qu'on récupère en une seule requête au lieu d'un `Equipement::trouver()` par prêt.
  - **Nombre de jours calculé en SQL** avec `julianday()` : le modèle renvoie des données prêtes à afficher, la vue n'a aucun calcul à faire.
  - **Paramètre `$aujourdhui`** (par défaut la date du jour) : l'application utilise la vraie date, et les tests fixent la date au 28/12/2026. Sans ce paramètre, le résultat des tests changerait chaque jour.
  - **Contrôleur** : `PretController::retards()` tient en une ligne : appeler le modèle, choisir la vue.
  - **Route** `GET /prets/retards` : c'est une lecture, donc GET. Elle n'entre pas en conflit avec `/prets/{id}/retour`, car `{id}` n'accepte que des chiffres.
  - **Vue** `retards.php` : tableau avec l'e-mail pour pouvoir relancer l'emprunteur, retard en rouge, lien vers la fiche, et message « Aucun prêt en retard » si la liste est vide. Lien « Retards » ajouté dans le menu.
  - **Tests** : 4 vérifications (prêt trouvé, 8 jours calculés, pas de retard le jour même, plus de retard après le retour).
- **Résultat** : `/prets/retards` affiche le prêt de Hery avec 8 jours de retard ; après « Enregistrer le retour », la page affiche « Aucun prêt en retard ». L'audit `grep` ne montre toujours aucune dépendance interdite.
- **Limites constatées** :
  - `julianday()` est propre à SQLite : en passant à PostgreSQL (séance 7), il faudra réécrire ce calcul.
  - Le nombre de jours est calculé au moment de l'affichage, aucun historique des retards n'est conservé.
  - Il n'y a pas de relance automatique : il faut ouvrir la page pour voir les retards.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**

**4\. Pourquoi tester un modèle sans passer par le navigateur ?**

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

**6\. Deux limites de ce MVC fait maison**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-04/` du dépôt public  
- [ ] Captures dans `journal/seance-04/captures/`  
- [ ] Sources placées dans `seance-04/`, commits poussés  
- [ ] Tag `seance-04` créé et poussé