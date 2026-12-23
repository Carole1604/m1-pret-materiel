# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186  |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella  |
| **Date** | 23/12/2026 |
| **Durée réelle** | 1h35 |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 02d7931 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|15 min  | 1 | 	Création de la page liste.html, structure HTML, tableau de trois équipements et test dans Firefox | À 360 px, la colonne Action du tableau n'est pas visible entièrement | Le tableau a ensuite été rendu responsive avec la classe table-responsive lors de l'intégration de Bootstrap  |
| 15min | 2 | Création du formulaire avec les champs emprunteur, e-mail, équipement, dates et remarques | Compréhension des attributs id, name et du type du bouton | Utilisation de name pour identifier les données envoyées à PHP et de type="submit" pour soumettre le formulaire  |
| 25 min | 3 | Intégration de Bootstrap 5.3, création de la navigation responsive, mise en forme du tableau et du formulaire. |Placement incorrect du fichier JavaScript Bootstrap et compréhension des classes Bootstrap. | Placement du script avant </body> et utilisation des classes Bootstrap adaptées. |
| 10 min | 4 | Tests responsive des trois pages à 360, 768 et 1280 px. Réalisation de neuf captures d'écran. | Vérification de l'affichage sur différentes dimensions. |Utilisation du mode responsive de Firefox et adaptation du tableau avec table-responsive |
| 15 min  | 5 | Création de detail.html avec les informations du vidéoprojecteur, le bouton Emprunter et l'historique des prêts | Organisation des informations et choix entre les liens et les boutons. | Utilisation des balises HTML sémantiques et des liens <a> pour naviguer entre les pages |
| 15 min | 6 | Personnalisation de Bootstrap avec la charte graphique ITU dans style.css. | Compréhension des variables CSS de Bootstrap. |Redéfinition des couleurs primaire et succès avec les variables CSS et des règles complémentaires|

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Il permet au navigateur d'adapter la largeur de la page à celle de l'écran de l'appareil 
Nous avons séparer thead et tbody car ils ont chacun leur rôle : thead contient les titres des colonnes du tableau et tbody contient les données des équipements  

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id permet d'identifier un champ dans la page HTML et de relier à son label. name definit le nom de la donnée envoyée au serveur. C'est name que PHP utilise pour récupérer la valeur du champ. 

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie en dessous de 992 px. La classe navbar-expand-lg commande ce comportement : à partir du seuil lg (992 px), le menu s'affiche horizontalement ; en dessous, il est remplacé par le bouton de navigation.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie 1/ niveau** : Partie 1 – niveau 1   
- **Essai seul avant le prompt** (durée, résultat) :  création de la structure du projet et rédaction de la page liste. (10min)
- **Prompt envoyé** :  demande d'accompagnement pour réaliser et vérifier la page liste. 
- **Réponse retenue** (résumé) :  explications sur la structure HTML, les tableaux et les tests responsive.
- **Vérification effectuée** : affichage dans Firefox et test à 360 px.
- **Apprentissage** une page peut s'afficher correctement sur ordinateur sans être adaptée aux petits écrans 

### Échange n° 2

- **Partie / niveau** : Partie 2 – niveau 1.
- **Essai seul avant le prompt** :  Création du formulaire HTML et ajout des champs demandés.
- **Prompt envoyé** :  Demande d'aide pour comprendre et corriger les attributs du formulaire, notamment id, name, type="email" et le bouton.
- **Réponse retenue** : Explications sur le rôle des attributs et correction de la structure du formulaire.
- **Réponse rejetée ou modifiée** : Correction de certaines propositions initiales, notamment le nom du champ emprunteur et le type du bouton. 
- **Vérification effectuée** : Test des champs obligatoires, de l'adresse e-mail et du focus en cliquant sur les labels.
- **Apprentissage** : J'ai compris la différence entre id et name, ainsi que le fonctionnement de la validation native HTML.

### Échange n° 3 

- **Partie / niveau :** Partie 3 – intégration de Bootstrap.
- **Essai seul avant le prompt :** Intégration des fichiers CSS et JavaScript Bootstrap et début de la mise en forme des pages.
- **Prompt envoyé :** Demande d'accompagnement pour intégrer Bootstrap et rendre la navigation, le tableau et le formulaire responsive.
- **Réponse retenue :** Explications sur les classes Bootstrap, la barre de navigation, les badges, les boutons et la grille.
- **Réponse rejetée ou modifiée :** Correction du placement du script JavaScript et adaptation des classes selon les besoins.
- **Vérification effectuée :** Affichage des trois pages dans Firefox, test du menu mobile et vérification du formulaire à différentes largeurs.
- **Apprentissage :** J'ai appris à utiliser les classes Bootstrap pour mettre en forme une page sans écrire beaucoup de CSS personnalisé.

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :--- | :--- | :--- | :--- |
| Le tableau déborde sur un écran de 360 px. | Le tableau contient plusieurs colonnes et dépasse la largeur disponible. | Utilisation de `table-responsive` autour du tableau. | Tester les pages sur différentes tailles d'écran. |
| Le menu Bootstrap ne fonctionnait pas correctement au début. | Le script JavaScript Bootstrap était mal placé dans le document HTML. | Placement du script Bootstrap juste avant `</body>`. | Respecter la structure HTML et placer les scripts à la fin du body. |
| Les champs de date ne s'affichaient pas correctement côte à côte. | Mauvaise organisation des éléments dans la grille Bootstrap. | Utilisation de `row` et de deux `col-md-6` pour organiser les champs. | Vérifier l'imbrication des éléments de la grille Bootstrap. |
| Le formulaire ne devait pas seulement afficher un bouton. | Le bouton était initialement défini avec `type="button"`. | Remplacement par `type="submit"`. | Choisir le type de bouton selon son rôle. | 

## 5\. Défi de niveau B

- **Défi choisi** (A, B, C ou D) : B — Charte ITU
- **Démarche suivie** :  Modification du fichier css/style.css pour personnaliser les variables CSS de Bootstrap. Utilisation du bleu #222E76 comme couleur primaire et du vert #76B729 comme couleur de succès. Adaptation des boutons principaux et des badges de disponibilité 
- **Résultat** :  Les trois pages utilisent désormais les couleurs de la charte ITU. Les modifications sont visibles sur les boutons et les badges.
- **Limites constatées** : Certaines variables Bootstrap ne suffisent pas à modifier tous les composants. Des règles CSS complémentaires ont donc été nécessaires.


## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
- <header> : représente l'en-tête d'une page ou d'une section.
- <nav> : contient les liens de navigation.
- <main> : contient le contenu principal de la page.
- <footer> : représente le pied de page (informations de contact, droits d'auteur, etc.). 

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
Pour indiquer clairement à quoi correspond un champ de formulaire.
- for dans le label doit avoir la même valeur que id dans le champ.
- Cela améliore l'accessibilité et permet de cliquer sur le texte du label pour sélectionner le champ. 

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
- À 500 px : la largeur est inférieure au breakpoint md (768 px), donc la colonne occupe 100 % de la largeur.
- À 900 px : la largeur dépasse 768 px, donc la colonne occupe 50 % de la largeur. 

**4\. Différence entre `container` et `container-fluid`**
- container : possède une largeur maximale qui varie selon la taille de l'écran.
- container-fluid : occupe toujours 100 % de la largeur disponible 

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
Si les deux règles ont la même spécificité, celle qui est chargée en dernier est généralement prioritaire.
Par exemple, si style.css est chargé après Bootstrap, sa propriété prend généralement le dessus.

**6\. Intérêt et coût d'un framework CSS**
Intérêts :
- Gagner du temps dans la création des pages.
- Avoir un design cohérent.
- Faciliter l'adaptation aux différentes tailles d'écran (responsive design).
- Réutiliser des classes déjà prêtes.
Coûts :
- Dépendre d'un framework externe.
- Charger du CSS parfois inutile.
- Avoir moins de liberté si on ne maîtrise pas sa personnalisation.
- Devoir apprendre ses classes et son fonctionnement. 

---

## 7\. Bilan

- **Une notion maintenant claire** :  notions sur bootstrap
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 25%  
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑  |
| Formulaire HTML | ☐ | ☐ | ☑  | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑  | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑  | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☑  |

---

## 8\. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-01/` du dépôt public  
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [ ] Sources placées dans `seance-01/`, commits poussés  
- [ ] Tag `seance-01` créé et poussé