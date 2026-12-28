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
|  | 3 |  |  |  |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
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

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies |  |  |
| `grep -rn "Database" app/Controllers app/Views` |  |  |
| \`grep \-rnE "echo | \<html | \<div" app/Models\` |
| \`grep \-rnE "\$\_GET | \$\_POST" app/Models app/Views\` |  |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302\) |  |  |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :  
- **Même modification dans la séance 2 : fichiers concernés** :  
- **Conclusion sur la séparation des responsabilités** :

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

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-04/captures/`) :  
- **Limites constatées** :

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