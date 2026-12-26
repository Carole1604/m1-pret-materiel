# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186 |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 23/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Linux Mint 22.1, PHP 8.3.6 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10 min | 1 |  Mise en place : copie de seance-01 en seance-02, renommage en .php, création de data/, inc/ et .gitignore, correction des liens | pas de difficultés|  |
|  | 2 | Liste alimentée par la base, pastilles avec match, message « Aucun équipement » | match inversé, <span> hors du <td> | Valeur testée à gauche du =>, <span> dans le <td> |
|  | 3 | 	Formulaire : liste dynamique, présélection, validation serveur, conservation de la saisie, transaction et redirection | WHERE après ORDER BY, value sur la référence, noms de colonnes faux dans l'INSERT | Ordre des clauses SQL, value = id, correspondance champ → colonne dans execute() |
|  | 4 | detail.php dynamique : équipement lu par requête préparée, historique trié, bouton « Emprunter » conditionnel, 404 si l'id est invalide, redirection du formulaire vers le détail | Parse error (else en trop), code de liste.php collé dans la carte | Un seul if/else/endif autour de la carte et de l'historique, toute la logique dans le bloc PHP du haut |
|  | 5 | Création de inc/header.php et inc/footer.php, variables $titre et $pageActive, les 4 pages les utilisent, page d'accueil créée | </main> en double, footer non remplacé dans detail.php | Suppression des </main> en trop, require du footer partout |
|  | 6 |  |  |  |
|  | 7 |  |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
- À chaque exécution, schema.sql commence par DROP TABLE IF EXISTS, qui supprime les tables et toutes leurs données avant de les recréer. La base repart donc de zéro : on retrouve toujours 4 équipements, et le second VP-001 ne provoque pas d'erreur UNIQUE, car le premier a été supprimé avec la table.
- Le rôle de ERRMODE_EXCEPTION est toute erreur SQL lance une PDOException. Sans ce réglage, une requête qui échoue renvoie juste false, et on ne s'en rend pas compte. 
- Sqlite n'est pas versionné car il est régénérable, c'est un fichier binaire qui change sans arrêt, et il contient des données personnelles

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : 
- Ces deux lignes produisent exactement le même HTML. <?= est plus court et plus lisible au milieu du HTML, et le point-virgule y est facultatif. On le réserve à l'affichage d'une valeur. Pour de la logique (if, foreach, calculs), on utilise <?php ... ?> 
- Cette valeur est écrite dans un attribut HTML (href="detail.php?id=...") sans passer par e(). Le (int) garantit qu'aucun caractère dangereux (", <, >) ne peut s'y glisser. C'est une autre façon de sécuriser l'affichage : quand on sait que la valeur doit être un nombre, on la force en nombre.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Sans redirection, la dernière requête du navigateur est le POST. F5 le renvoie, et le navigateur demande « Renvoyer les données du formulaire ? ». Avec la redirection, la dernière requête est un GET vers liste.php, donc F5 recharge simplement la liste. Ce mécanisme s'appelle Post / Redirect / Get (PRG) 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Dans seance-01/liste.html, le haut va de la ligne 1 à 42 (de <!DOCTYPE à <main>), soit 42 lignes, et le bas de la ligne 76 à 83, soit 8 lignes. Cela fait environ 50 lignes par page × 3 pages = 150 lignes dupliquées. Après factorisation, il n'en reste que 49, dans inc/. 
La difference entre include et require: 
- avec include, si le fichier est introuvable, PHP affiche un Warning et continue : la page s'affiche, sans le pied de page ;
- avec require, PHP déclenche une Fatal error et arrête le script.
Ce qu'il y a de fragile: 
- header.php utilise $titre et $pageActive sans les déclarer. Rien n'indique qu'il en a besoin, sauf en lisant son code.
- Si une page oublie $titre, on obtient un Warning: Undefined variable et un titre vide. Si elle oublie $pageActive, aucun lien n'est actif. Fais le test pour noter le message exact.
-Toutes les variables sont partagées : une variable de la page (par exemple $stmt ou $classe) peut être écrasée par un fichier inclus, ou l'inverse.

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
| Formulaire vide | Alerte avec 5 erreurs, champs en rouge  |  |
| E-mail invalide | L'adresse e-mail n'est pas valide », saisie conservée |  |
| Retour antérieur à la sortie | Le retour prévu ne peut pas être antérieur… |  |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers la liste, équipement « Prêté », prêt dans la table |  |
| Actualisation (F5) après enregistrement | Simple rechargement de la liste, pas de nouvel envoi |  |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Veuillez choisir un équipement disponible », rien n'est enregistré |  |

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
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur, prêt enregistré sur RP-003
- **Comportement observé dans la page** : à l'ouverture de la page détail, une boîte d'alerte « XSS » s'affiche. Dans l'historique, le nom n'apparaît pas : la ligne commence directement par « · » et les dates. Avec Ctrl+U, le code source contient une vraie balise `<script>alert('XSS')</script>`.
- **Explication** : sans `e()`, le texte venant de la base est inséré tel quel dans le HTML. Le navigateur ne peut pas savoir que c'était un nom : il voit une balise `<script>` et exécute son contenu. Le script étant stocké en base, il s'exécute chez chaque personne qui ouvre la page (XSS stockée). Un attaquant pourrait s'en servir pour voler des cookies de session ou rediriger vers un faux site.
- **Correction appliquée et résultat** : `e()` remis (`<?= e($pret['emprunteur']) ?>`). Après rechargement, plus d'alerte, et le nom s'affiche comme du texte : `<script>alert('XSS')</script>`. Avec Ctrl+U, on voit `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;` : `htmlspecialchars` a transformé les caractères spéciaux pour qu'ils soient affichés et non interprétés. La requête préparée n'a pas empêché la faille : elle protège la base, pas l'affichage.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** :  
- **Réponse retenue** (résumé) :  
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :  
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  
- **Réponse retenue** :  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  | Toutes les pastilles grises, texte « HTML si vrai » affiché | match inversé, <span> hors du <td>, modèle de if recopié tel quel | Valeurs testées à gauche du =>, <span> dans le <td>, boucle dans le else |
| SQLSTATE[HY000]: General error: 1 near "WHERE": syntax error (formulaire.php, ligne 4) | WHERE placé après ORDER BY | WHERE … ORDER BY … | Respecter l'ordre des clauses SQL |
| SQLSTATE[HY000]: General error: 1 table prets has no column named nom_emprunteur (formulaire.php, ligne 52) | Noms des champs du formulaire utilisés à la place des colonnes |emprunteur, date_retour_prevue  | Relire schema.sql avant d'écrire un INSERT |
| Not Found – The requested resource /formulaire.php was not found on this server. | Serveur php -S lancé depuis la racine du dépôt au lieu de seance-02/  |cd seance-02 puis relancer php -S localhost:8000 | Vérifier la ligne « Document root » au démarrage du serveur |
---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**

**3\. Rôle de `htmlspecialchars`, et faille évitée**

**4\. Pourquoi rediriger après un POST réussi ?**

**5\. Différence entre `include` et `require`**

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
- PHP Parse error: syntax error, unexpected token "else". La cause : un else: sans if: correspondant, et du code collé depuis une autre page. 
---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. 2\. 3\.  
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-02/` du dépôt public  
- [ ] Captures dans `journal/seance-02/captures/`  
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé