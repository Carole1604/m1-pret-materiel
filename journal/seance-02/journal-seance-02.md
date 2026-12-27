# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186 |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 23/12/2026 et 26/12/2026 |
| **Durée réelle** | 2h15min |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 0369e12 |
| **Système et version de PHP** | Linux Mint 22.1, PHP 8.3.6 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☑ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☑ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☑ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10 min | Mise en place | Copie de `seance-01` en `seance-02`, renommage en `.php`, création de `data/`, `inc/` et `.gitignore`, correction des liens | Commande `mkdir` lancée dans le mauvais dossier | Vérifier le chemin dans l'invite avant chaque commande |
| 10 min | 1 | Trous de `schema.sql`, `inc/db.php` et `init.php`, création de la base, vérification que `pret.sqlite` est ignoré | Mot `SEQUENCE` en trop après `NOT NULL`, compréhension de la seconde exécution | Un seul mot `UNIQUE`, rôle du `DROP TABLE IF EXISTS` |
| 10 min | 2 | Liste alimentée par la base, pastilles avec `match`, message « Aucun équipement » | `match` inversé, `<span>` hors du `<td>`, modèle de `if` recopié tel quel | Valeur testée à gauche du `=>`, `<span>` dans le `<td>`, boucle dans le `else` |
| 15 min | 3 | Formulaire : liste dynamique, présélection, validation serveur, conservation de la saisie, transaction et redirection | `WHERE` après `ORDER BY`, `value` sur la référence, noms de colonnes faux dans l'`INSERT` | Ordre des clauses SQL, `value` = `id`, correspondance champ → colonne dans `execute()` |
| 10 min | 4 | `detail.php` dynamique : requête préparée, historique trié, bouton « Emprunter » conditionnel, 404, redirection du formulaire vers le détail | *Parse error* (`else` en trop), code de `liste.php` collé dans la carte | Un seul `if/else/endif` autour de la carte et de l'historique, logique dans le bloc PHP du haut |
| 10 min | 5 | Création de `inc/header.php` et `inc/footer.php`, variables `$titre` et `$pageActive`, les 4 pages les utilisent, page d'accueil créée | `</main>` en double, footer non remplacé dans `detail.php` | Suppression des `</main>` en trop, `require` du footer partout |
| 15 min | 6 | Recherche vulnérable par concaténation, injection `' OR '1'='1`, correction par requête préparée. XSS stockée sur le nom de l'emprunteur, correction avec `e()` | Serveur lancé depuis la racine (« Not Found »), recherche exacte sensible aux accents | Relancer `php -S` depuis `seance-02/`, saisir `Caméra` exactement |
| 10 min | 7 | Défi D : tableau de bord sur `index.php` avec une requête `GROUP BY` | Un état sans équipement n'apparaît pas dans le résultat | Tableau des 3 états initialisé à 0, puis rempli |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
- À chaque exécution, schema.sql commence par DROP TABLE IF EXISTS, qui supprime les tables et toutes leurs données avant de les recréer. La base repart donc de zéro : on retrouve toujours 4 équipements, et le second VP-001 ne provoque pas d'erreur UNIQUE, car le premier a été supprimé avec la table.
- Le rôle de ERRMODE_EXCEPTION est toute erreur SQL lance une PDOException. Sans ce réglage, une requête qui échoue renvoie juste false, et on ne s'en rend pas compte. 
- Sqlite n'est pas versionné car il est régénérable, c'est un fichier binaire qui change sans arrêt, et il contient des données personnelles

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : 
- Ces deux lignes produisent exactement le même HTML. `<?=` est plus court et plus lisible au milieu du HTML, et le point-virgule y est facultatif. On le réserve à l'affichage d'une valeur. Pour de la logique (if, foreach, calculs), on utilise `<?php ... ?>` 
- Cette valeur est écrite dans un attribut HTML (href="detail.php?id=...") sans passer par e(). Le (int) garantit qu'aucun caractère dangereux (", <, >) ne peut s'y glisser. C'est une autre façon de sécuriser l'affichage : quand on sait que la valeur doit être un nombre, on la force en nombre.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après un enregistrement, la page fait une redirection (`header('Location: detail.php?id=…')`). La dernière requête du navigateur est donc un GET vers la page détail, et F5 recharge simplement cette page, sans renvoyer le formulaire.
Sans redirection, la dernière requête est le POST. F5 le renvoie, et le navigateur demande « Renvoyer les données du formulaire ? ». Dans mon test, le second envoi a été refusé (« Veuillez choisir un équipement disponible »), car l'équipement était déjà passé à « Prêté » : la validation côté serveur a évité un doublon. Ce mécanisme s'appelle Post / Redirect / Get (PRG).

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Dans seance-01/liste.html, le haut va de la ligne 1 à 42 (de `<!DOCTYPE` à `<main>`), soit 42 lignes, et le bas de la ligne 76 à 83, soit 8 lignes. Cela fait environ 50 lignes par page × 3 pages = 150 lignes dupliquées. Après factorisation, il n'en reste que 49, dans inc/. 
La difference entre include et require: 
- avec include, si le fichier est introuvable, PHP affiche un Warning et continue : la page s'affiche, sans le pied de page ;
- avec require, PHP déclenche une Fatal error et arrête le script.
Ce qu'il y a de fragile: 
- header.php utilise $titre et $pageActive sans les déclarer. Rien n'indique qu'il en a besoin, sauf en lisant son code.
-  Si une page oublie `$titre`, PHP affiche `Warning: Undefined variable $titre` et le titre de l'onglet est vide. Si elle oublie `$pageActive`, aucun lien du menu n'est actif.
- Toutes les variables sont partagées : une variable de la page (par exemple $stmt ou $classe) peut être écrasée par un fichier inclus, ou l'inverse.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas, et les deux protections ne sont pas interchangeables, car elles n'agissent pas au même moment :

- La **requête préparée** protège la **base de données** contre l'**injection SQL**, au moment où la donnée **entre** dans une requête. La valeur est envoyée séparément, elle ne peut jamais devenir du code SQL. Elle sert pour tout `SELECT`, `INSERT` ou `UPDATE` qui contient une valeur venant de l'utilisateur.
- L'**échappement HTML** (`htmlspecialchars`, notre fonction `e()`) protège la **page** contre la **faille XSS**, au moment où la donnée **sort** vers le HTML. Les caractères `<`, `>`, `"` et `'` sont transformés pour être affichés au lieu d'être interprétés.

L'expérience B le prouve : le prêt `<script>alert('XSS')</script>` a été enregistré avec une requête préparée, donc sans risque pour la base, mais le script s'est quand même exécuté à l'affichage sans `e()`. À l'inverse, `e()` n'empêcherait pas `' OR '1'='1` de modifier une requête concaténée.

Il faut donc les **deux** : requête préparée pour toute valeur envoyée à la base, échappement pour toute valeur affichée dans la page.

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Alerte listant 5 erreurs (nom, e-mail, deux dates, équipement), champs entourés de rouge | Oui |
| E-mail invalide | « L'adresse e-mail n'est pas valide », les autres valeurs saisies sont conservées | Oui |
| Retour antérieur à la sortie | « Le retour prévu ne peut pas être antérieur à la date de sortie », dates conservées | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers la page détail de l'équipement, prêt en haut de l'historique avec « En cours », équipement « Prêté » dans la liste | Oui |
| Actualisation (F5) après enregistrement | Simple rechargement de la page détail, aucun nouvel envoi, aucun doublon | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | « Veuillez choisir un équipement disponible », rien n'est enregistré | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** :
  `$sql = "SELECT * FROM equipements WHERE designation = '" . $q . "' ORDER BY reference";`
  puis `$equipements = $pdo->query($sql)->fetchAll();`

- **Recherche normale** :
  `Caméra` → une seule ligne affichée : CA-007 · Caméra · En panne.
  Remarque : avec `=`, la recherche est exacte. `camera` (sans accent ni majuscule) ne donne aucun résultat.

- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête obtenue : `SELECT * FROM equipements WHERE designation = '' OR '1'='1' ORDER BY reference`
  - Résultat : les 4 équipements s'affichent, alors qu'aucun ne porte ce nom.
  - Explication : la première apostrophe de la saisie ferme la chaîne SQL. La suite, `OR '1'='1`, n'est plus du texte mais du code SQL ajouté à la requête. Comme `'1'='1'` est toujours vrai, la condition `WHERE` est vraie pour chaque ligne. L'utilisateur a donc modifié la requête.

- **Correction appliquée** :
  `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation = :q ORDER BY reference');`
  `$stmt->execute(['q' => $q]);`

- **Résultat après correction** :
  `Caméra` donne toujours CA-007. `' OR '1'='1` affiche « Aucun équipement » : la saisie est envoyée séparément de la requête et traitée comme un simple texte. SQLite cherche une désignation qui s'écrit littéralement `' OR '1'='1`, et il n'y en a aucune.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` (detail.php, ligne 73)
- **Valeur enregistrée** : le nom s'affiche comme du texte : (vide) Avec Ctrl+U `<script>alert('XSS')</script>` comme nom d'emprunteur, prêt enregistré sur RP-003
- **Comportement observé dans la page** : à l'ouverture de la page détail, une boîte d'alerte « XSS » s'affiche. Dans l'historique, le nom n'apparaît pas : la ligne commence directement par « · » et les dates. Avec Ctrl+U, le code source contient une vraie balise `<script>alert('XSS')</script>`.
- **Explication** : sans `e()`, le texte venant de la base est inséré tel quel dans le HTML. Le navigateur ne peut pas savoir que c'était un nom : il voit une balise `<script>` et exécute son contenu. Le script étant stocké en base, il s'exécute chez chaque personne qui ouvre la page (XSS stockée). Un attaquant pourrait s'en servir pour voler des cookies de session ou rediriger vers un faux site.
- **Correction appliquée et résultat** : `e()` remis (`<?= e($pret['emprunteur']) ?>`). Après rechargement, plus d'alerte, et le nom s'affiche comme du texte :  Avec Ctrl+U, on voit `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;` : `htmlspecialchars` a transformé les caractères spéciaux pour qu'ils soient affichés et non interprétés. La requête préparée n'a pas empêché la faille : elle protège la base, pas l'affichage.

---

## 5\. Journal IA

### Échange n° 1

- **Partie / niveau** : Mise en place et partie 1, niveau 1
- **Essai seul avant le prompt** : copie du dossier, complétion des trous de `schema.sql`, `db.php` et `init.php`
- **Prompt envoyé** : demande de vérification de la structure du dossier et des fichiers complétés
- **Réponse retenue** : `SEQUENCE` en trop dans la contrainte `UNIQUE`, indices pour les trous de `db.php` et `init.php`, vérification du `.gitignore` avec `git check-ignore`
- **Réponse rejetée ou modifiée** : ma première explication de la seconde exécution (« la référence n'est pas unique ») était fausse, je l'ai reformulée autour du `DROP TABLE`
- **Vérification effectuée** : `php init.php` (4 équipements), `git check-ignore -v data/pret.sqlite`
- **Apprentissage** : `init.php` réinitialise entièrement la base, car `schema.sql` supprime les tables avant de les recréer.

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt** : complétion des trous de `liste.php`, essai de pastilles avec `match` et du message de liste vide
- **Prompt envoyé** : demande de vérification, puis du code corrigé
- **Réponse retenue** : `match` remis dans le bon sens, `<span>` placé dans le `<td>`, boucle placée dans le `else` (code corrigé fourni par l'IA)
- **Réponse rejetée ou modifiée** : mes réponses sur `<?=` et `(int)` étaient incomplètes, je les ai corrigées après explication
- **Vérification effectuée** : couleurs des pastilles dans le navigateur, test de la liste vide avec `WHERE 0`
- **Apprentissage** : `match` compare la valeur testée à gauche du `=>` et renvoie la valeur de droite.

### Échange n° 3

- **Partie / niveau** : Partie 3, étapes A et B, niveau 2
- **Essai seul avant le prompt** : requête des équipements disponibles, liste déroulante, premier bloc de validation
- **Prompt envoyé** : demande de relecture et de la version corrigée
- **Réponse retenue** : `WHERE` placé avant `ORDER BY`, `value` = `id`, présélection avec `selected`, lecture champ par champ avec `trim()` et `(int)`, comparaison des dates, requête préparée pour vérifier la disponibilité
- **Réponse rejetée ou modifiée** : mon `array_merge($valeurs, $_POST)` a été remplacé, car il ne nettoyait pas les valeurs et recopiait toutes les clés envoyées
- **Vérification effectuée** : formulaire vide, e-mail invalide, dates inversées, équipement prêté modifié dans les outils de développement
- **Apprentissage** : la validation côté navigateur se contourne facilement, seule la validation côté serveur protège la base.

### Échange n° 4

- **Partie / niveau** : Partie 3, étapes C et D, niveau 2
- **Essai seul avant le prompt** : alerte d'erreurs, `value` des champs, premier `INSERT` et `UPDATE`
- **Prompt envoyé** : demande de la version finale (usage limite pour le niveau 2, je le signale)
- **Réponse retenue** : `selected` sur l'option au lieu d'un `value` sur le `<select>`, classe `is-invalid`, noms de colonnes corrigés, transaction `beginTransaction` / `commit` / `rollBack`, redirection
- **Réponse rejetée ou modifiée** : aucune, mais j'ai relu chaque ligne avant de la coller
- **Vérification effectuée** : saisie conservée après erreur, prêt valide puis contrôle de l'état dans la liste, F5 avec et sans redirection
- **Apprentissage** : une transaction garantit que les deux requêtes réussissent ensemble ou sont annulées ensemble.

### Échange n° 5

- **Partie / niveau** : Parties 4 et 5, niveau 2
- **Essai seul avant le prompt** : requête préparée de l'équipement et début du `if` dans `detail.php`, création de `header.php` et `footer.php`
- **Prompt envoyé** : demande de vérification, puis du code complet de `detail.php` et de la factorisation
- **Réponse retenue** : `detail.php` corrigé (404, historique, bouton conditionnel), `header.php`, `footer.php` et `index.php`, variables `$titre` et `$pageActive`
- **Réponse rejetée ou modifiée** : j'ai corrigé moi-même les `</main>` en double et le footer non remplacé, après vérification par l'IA
- **Vérification effectuée** : `detail.php?id=1`, `2`, `4`, `999` et `abc`, code 404 dans l'onglet Réseau, titres et lien actif sur les 4 pages
- **Apprentissage** : un fichier inclus partage toutes les variables de la page, c'est pratique mais fragile.

### Échange n° 6

- **Partie / niveau** : Partie 6, niveau 2
- **Essai seul avant le prompt** : ajout du champ de recherche, tests de recherche
- **Prompt envoyé** : demande d'explication du « Not Found », de la recherche sans résultat, puis de la place du `else` pour la correction
- **Réponse retenue** : serveur relancé depuis `seance-02/`, recherche exacte avec `=`, correction par requête préparée, démarche de l'expérience XSS
- **Réponse rejetée ou modifiée** : j'avais recopié les consignes au lieu de mes observations pour l'expérience B, je les ai remplacées
- **Vérification effectuée** : `' OR '1'='1` avant et après correction, alerte XSS puis affichage en texte, code source avec Ctrl+U
- **Apprentissage** : la requête préparée protège la base et l'échappement protège la page, il faut les deux.

### Échange n° 7

- **Partie / niveau** : Partie 7, défi D, niveau 3
- **Essai seul avant le prompt** : choix du défi D
- **Prompt envoyé** : demande d'un brouillon du tableau de bord
- **Réponse retenue** : requête `GROUP BY etat` avec `COUNT(*)`, `PDO::FETCH_KEY_PAIR`, tableau des 3 états initialisé à 0, cartes Bootstrap
- **Réponse rejetée ou modifiée** : aucune, chaque choix est justifié en section 7
- **Vérification effectuée** : compteurs avant et après un prêt, affichage à 360 px
- **Apprentissage** : `GROUP BY` ne renvoie pas les groupes vides, il faut les prévoir côté PHP.

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Aucun message : pastilles toutes grises, texte « … HTML si vrai … » affiché (liste.php) | `match` inversé, `<span>` hors du `<td>`, modèle de `if` recopié tel quel | Valeurs testées à gauche du `=>`, `<span>` dans le `<td>`, boucle dans le `else` | Vérifier le HTML généré avec Ctrl+U |
| `SQLSTATE[HY000]: General error: 1 near "WHERE": syntax error` (formulaire.php, ligne 4) | `WHERE` placé après `ORDER BY` | `WHERE … ORDER BY …` | Respecter l'ordre des clauses SQL |
| `SQLSTATE[HY000]: General error: 1 table prets has no column named nom_emprunteur` (formulaire.php, ligne 52) | Noms des champs du formulaire utilisés à la place des noms de colonnes | `emprunteur`, `date_retour_prevue` | Relire `schema.sql` avant d'écrire un `INSERT` |
| `PHP Parse error: syntax error, unexpected token "else"` (detail.php, ligne 69) | Un `else:` sans `if:` correspondant, code collé depuis `liste.php` | Un seul `if / else / endif` autour de la carte et de l'historique | Ne pas recopier un bloc d'une autre page sans l'adapter |
| Aucun message : balise `</main>` en double (liste.php, formulaire.php) | `footer.php` commence déjà par `</main>` | Suppression du `</main>` dans les pages | Vérifier avec `grep -rl "</main>"` |
| `Not Found – The requested resource /formulaire.php was not found on this server.` | Serveur `php -S` lancé depuis la racine du dépôt au lieu de `seance-02/` | `cd seance-02` puis relancer `php -S localhost:8000` | Vérifier la ligne « Document root » au démarrage |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, tableau de bord
- **Démarche suivie** :
  - Une seule requête de regroupement : `SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat`. Le calcul est fait par SQLite au lieu de récupérer tous les équipements et de les compter en PHP.
  - `query()` et non `prepare()`, car la requête ne contient aucune valeur venant de l'utilisateur.
  - `PDO::FETCH_KEY_PAIR` transforme directement les deux colonnes en tableau `état => nombre`.
  - Tableau `$compteurs` des 3 états initialisé à 0, puis rempli : `GROUP BY` ne renvoie pas un état sans équipement, qui disparaîtrait au lieu d'afficher 0.
  - Les nombres sont affichés sans `e()`, car ils sont calculés par la base. L'état est échappé avec `e()`, car c'est du texte venant de la base.
  - Une carte Bootstrap par état, avec `col-md-4` : 3 colonnes sur ordinateur, l'une sous l'autre sur mobile.
- **Résultat** :
  ![Tableau de bord à 360 px](captures/360index.png)
  2 disponibles, 1 prêté, 1 en panne, 4 au total. Après un prêt sur RP-003 : 1 disponible, 2 prêtés.
- **Limites constatées** :
  - Le `match` des couleurs est copié dans trois fichiers (`liste.php`, `detail.php`, `index.php`).
  - La liste des états est écrite en dur dans `$compteurs`, en plus du `CHECK` de `schema.sql` : un nouvel état devrait être ajouté à deux endroits.*

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**

GET pour rechercher (lire), POST pour écrire (créer ou modifier). Et j'ai utilisé get dans liste.php pour pouvoir rechercher et POST dans formulaire.php pour pouvoir créer. 

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**

parce que l'utilisateur peut modifier la requête » : c'est exactement le danger de la concaténation. 

**3\. Rôle de `htmlspecialchars`, et faille évitée**
- Sans e() : une boite d'alerte s'ouvrait et le nom n'apparaissait pas 
- avec e() : il n'y avait pas d'erreur et il s'affichait comme du texte  `<script>alert('XSS')</script>`. 
- la faille est donc le XSS

**4\. Pourquoi rediriger après un POST réussi ?**
Il faut rediriger après un POST réussi car sans redirection F5 renvoie et le navigateur demande de renvoyer les données du formulaire et le second envoi est refusé car la validation côté serveur a évité un doublon. Le mecanisme s'appelle Post/Redirect/GET =(PRG)

**5\. Différence entre `include` et `require`**

include si le fichier est introuvable , on affiche un warning mais require php declenche un fatal erreur et arrete le script  

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
- les requêtes SQL sont écrites au debut du page 
- j'ai recopier la bloc de fonction couleur dans detail.php , index.php et liste.php 

---

## 9\. Bilan

- **Une notion maintenant claire** :  l'utilisation de GET et POST , la fonction e()
- **Une notion encore floue** :  les reqêtes préparés
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  liste.php ligne 4 
- **Part du travail assistée par l'IA** (estimation en %) :  50%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. la bloc de code qui definit les couleurs dans detail.php , index.php et liste.php   
2\. les états écrits à deux endroits 
3\. les requêtes SQL écrites dans les pages 
- **Question à poser en début de séance 3** : Le match des couleurs est copié dans trois pages : comment l'écrire une seule fois et le réutiliser partout ? 
Quand faut-il utiliser e(), et quand le (int) suffit-il ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑| ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☑ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé