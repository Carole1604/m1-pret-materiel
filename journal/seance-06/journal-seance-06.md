# Journal de la séance 6 : Docker

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186 |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 30/12/2026 |
| **Durée réelle** | 2h00 |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | 51c3985 |
| **Système et version de Docker** |  Linux Mint 22.1 et Docker version 29.1.3, build f52814d |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lancer et arrêter un conteneur | ☐ | ☐ | ☑ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☑ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☑ | ☐ |
| Utiliser un volume pour conserver des données | ☑ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☑ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

- `docker --version` : `Docker version 29.1.3, build f52814d`
- `docker run hello-world` : l'image `hello-world:latest` a été téléchargée depuis Docker Hub, puis le conteneur a affiché « Hello from Docker! This message shows that your installation appears to be working correctly. » Aucune erreur, pas besoin de `sudo`.
- `docker compose version` : `Docker Compose version v5.0.1` 

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 20 min | 1 | Commandes d'observation (`run`, `images`, `ps -a`), `composer install` et tests de l'application lancés dans des conteneurs | Port 8080 déjà occupé par un conteneur `phpmyadmin` d'un autre projet ; `vendor/` aurait appartenu à root | `docker stop phpmyadmin` ; option `--user "$(id -u):$(id -g)"` |
| 15 min | 2 | `docker/apache.conf`, `docker/entrypoint.sh`, `Dockerfile` (6 trous), `.dockerignore`, construction de l'image (`docker build`, 2 min 24) et lancement (`docker run -p 8080:80`) | Sous Apache, les pages 404 et 405 étaient renvoyées avec le code 200 | Dans `erreur()`, page capturée avec `ob_start()` et confiée à la réponse de Flight avant l'envoi |
| 10 min | 3 | `docker-compose.yml` (service `web`, port 8080:80, variable `DB_FILE`, volume `donnees`), `config/config.php` avec `getenv('DB_FILE')` et valeur par défaut, tests `up --build`, prêt créé, `down`/`up`, `down -v`, application et tests sans Docker | Avertissement `No services to build` sans `--build` | Aucun problème : l'image existait déjà |
| 15 min | 4 | Expérience A : persistance avec volume, perte des données avec `down -v`, perte des données sans volume (lignes en commentaire), `docker volume inspect` | Comprendre pourquoi le prêt disparaît sans volume | Sans volume, la base est dans le conteneur, supprimé par `down` |
| 10 min | 5 | Expérience B : deux constructions sans modification, puis après modification d'une vue et de `composer.json`, `docker history` et `docker images` | Avertissement possible sur `composer.lock` après la modification de `composer.json` | `composer update --lock` (rien à modifier : une description ne change pas les dépendances) |
| 15 min | 6 | Défi D : `docker-compose.override.yml` qui monte `app/`, `config/` et `public/` dans le conteneur, vérification de la fusion avec `docker compose config`, modification d'une vue visible sans reconstruire l'image | Choisir quoi monter sans masquer `vendor/` ni la base du volume | Montage des trois dossiers de code seulement, pas de la racine du projet |
### Partie 1 : commandes observées

| Commande | Sortie observée | Interprétation |
| :---- | :---- | :---- |
| `docker run --rm hello-world` | « Hello from Docker! », **sans** la ligne « Unable to find image… Pulling » d'hier | L'image `hello-world` est déjà sur ma machine depuis hier : Docker la réutilise sans la télécharger. Grâce à `--rm`, le conteneur est supprimé dès qu'il s'arrête. |
| `docker run --rm php:8.3-cli php -v` | Téléchargement de l'image (`Pulling from library/php`, une dizaine de couches), puis `PHP 8.3.38 (cli)` | L'image est téléchargée une seule fois, en plusieurs **couches**. Le conteneur contient PHP **8.3.38**, alors que ma machine a PHP **8.3.6** : chaque image embarque sa propre version de PHP. |
| `docker run --rm php:8.3-cli php -m` | 33 extensions, dont `PDO`, `pdo_sqlite`, `sqlite3`, `mbstring` | Les extensions nécessaires à l'application sont déjà présentes dans l'image, sans rien installer. Sur ma machine, j'avais dû installer `php8.3-sqlite3` moi-même. |
| `docker images` | 25 images, dont `php:8.3-cli` (750 Mo sur le disque, 188 Mo de contenu compressé) et `hello-world:latest` (25,9 ko) | Une image est un **modèle** stocké sur la machine. La taille varie énormément selon son contenu : `hello-world` ne contient qu'un petit programme, `php:8.3-cli` contient un système Debian complet avec PHP. |
| `docker ps -a` | Aucun conteneur `php:8.3-cli` ; le conteneur `hello-world` d'hier (`kind_hermann`) est toujours là, à l'état `Exited (0)` ; d'autres conteneurs de mes projets précédents, dont `phpmyadmin` qui occupe le port 8080 | Les conteneurs lancés avec `--rm` ont disparu. Celui d'hier, lancé **sans** `--rm`, reste stocké même arrêté. `Exited (0)` signifie qu'il s'est terminé normalement. |
| `docker run --rm --user "$(id -u):$(id -g)" -v "$(pwd)":/app -w /app composer:2 install` | Téléchargement de `composer:2`, puis `Installing flightphp/core (v3.19.6)` | Composer tourne dans un conteneur, mais installe `vendor/` **dans mon dossier**, grâce au volume `-v`. Il installe exactement la version de `composer.lock`. `--user` fait que `vendor/` m'appartient (`ls -ld vendor` : `carole carole`), et non à root. |
| `docker run --rm -v "$(pwd)":/app -w /app php:8.3-cli php tests/modeles.php` | 20 lignes `OK` et « Tous les tests sont réussis. » | Les tests passent avec le PHP 8.3.38 du conteneur, sans utiliser le PHP de ma machine : l'application fonctionne sans rien installer d'autre que Docker. |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : 
- **`--rm`** supprime automatiquement le conteneur dès qu'il s'arrête. Sans cette option, le conteneur arrêté reste stocké sur la machine : c'est le cas du conteneur `hello-world` lancé hier, toujours visible avec `docker ps -a` à l'état `Exited (0)`.
- **`-v "$(pwd)":/app`** monte un dossier de la machine hôte dans le conteneur : mon dossier actuel (`$(pwd)`) est visible dans le conteneur à l'emplacement `/app`. Le conteneur lit et modifie mes vrais fichiers : c'est ainsi que `composer install` a créé `vendor/` dans mon dossier, et que `php tests/modeles.php` a pu lire mes classes. Sans `-v`, le conteneur ne voit que les fichiers de son image.
- **La version de PHP du conteneur (8.3.38) diffère de celle de ma machine (8.3.6)**, car chaque image embarque son propre PHP, totalement indépendant de celui installé sur l'hôte. Cela ne pose pas de problème, car l'application ne dépend que de ce qui est **dans le conteneur** : c'est justement l'intérêt de Docker. Tant que la version majeure et mineure est la même (8.3) et que les extensions nécessaires sont présentes, le comportement est le même. Toute la classe utilisera la même image, donc la même version, quelle que soit la version installée sur chaque ordinateur.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

**Explication ligne par ligne des fichiers fournis**

`docker/apache.conf` :

| Ligne | Rôle |
| :---- | :---- |
| `<Directory /var/www/html/public>` | Les règles qui suivent s'appliquent au dossier `public/` de l'application dans le conteneur |
| `AllowOverride None` | Apache ignore les fichiers `.htaccess` : toute la configuration est dans ce fichier (plus sûr et plus rapide) |
| `Require all granted` | Tout le monde a le droit d'accéder aux fichiers de ce dossier |
| `FallbackResource /index.php` | Si l'adresse ne correspond à aucun fichier réel de `public/`, Apache exécute `index.php` : c'est le point d'entrée unique de la séance 3, comme `php -S ... -t public` |
| `</Directory>` | Fin du bloc |

`docker/entrypoint.sh` :

| Ligne | Rôle |
| :---- | :---- |
| `#!/bin/sh` | Le script est exécuté par le shell `sh` |
| `set -e` | Le script s'arrête à la première commande en erreur, au lieu de continuer |
| `cd /var/www/html` | Se place dans le dossier de l'application, pour que les chemins relatifs fonctionnent |
| `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` | Si le fichier de la base n'existe pas encore. `${DB_FILE:-data/pret.sqlite}` vaut la variable d'environnement `DB_FILE` si elle est définie, et `data/pret.sqlite` sinon |
| `echo "Première exécution : création de la base"` | Affiche un message dans les logs du conteneur |
| `runuser -u www-data -- php init.php` | Lance `init.php` avec l'utilisateur `www-data` (celui d'Apache), pour que la base créée lui appartienne et qu'Apache puisse ensuite y écrire |
| `fi` | Fin du `if` |
| `exec "$@"` | Remplace le script par la commande reçue en argument, c'est-à-dire le `CMD` du Dockerfile (`apache2-foreground`). Apache devient alors le processus principal du conteneur et reçoit directement les signaux d'arrêt (Ctrl+C) |

`Dockerfile` :

| Ligne | Rôle |
| :---- | :---- |
| `FROM php:8.3-apache` | Part de l'image officielle PHP 8.3 avec Apache |
| `ENV APACHE_DOCUMENT_ROOT=...public` | Définit une variable d'environnement : le dossier servi par Apache |
| `RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' ...` | Remplace, dans la configuration d'Apache, le dossier servi par défaut (`/var/www/html`) par `public/` |
| `COPY docker/apache.conf .../application.conf` | Copie notre configuration dans le dossier des configurations d'Apache |
| `RUN a2enconf application` | Active cette configuration |
| `RUN apt-get update && apt-get install -y --no-install-recommends git unzip && rm -rf /var/lib/apt/lists/*` | Installe `git` et `unzip`, dont Composer a besoin, sans paquets superflus, puis supprime la liste des paquets téléchargée pour alléger l'image. Tout est sur une seule ligne `RUN` pour ne créer qu'une couche |
| `COPY --from=composer:2 /usr/bin/composer /usr/bin/composer` | Récupère seulement le programme `composer` dans l'image `composer:2`, sans installer toute l'image |
| `WORKDIR /var/www/html` | Dossier de travail pour toutes les instructions suivantes |
| `COPY composer.json composer.lock ./` | Copie d'abord **seulement** les fichiers de dépendances |
| `RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist` | Installe les dépendances de `composer.lock`, sans les outils de développement (`--no-dev`), sans scripts, sans générer le chargeur (le code n'est pas encore copié), à partir d'archives (`--prefer-dist`) |
| `COPY . .` | Copie tout le code de l'application, sauf ce qu'exclut `.dockerignore` |
| `RUN composer dump-autoload --optimize && mkdir -p data && chown -R www-data:www-data data` | Génère le chargeur PSR-4 optimisé, crée `data/` et le donne à l'utilisateur d'Apache, qui doit pouvoir y écrire la base |
| `COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh` | Copie le script de démarrage |
| `RUN chmod +x ...` | Le rend exécutable |
| `EXPOSE 80` | Indique (documente) que le conteneur écoute sur le port 80 ; c'est `-p 8080:80` qui le publie réellement |
| `ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]` | Le script lancé à chaque démarrage du conteneur |
| `CMD ["apache2-foreground"]` | La commande transmise au script (`"$@"`) : démarre Apache au premier plan, ce qui garde le conteneur en vie |

> Réponse :
- **Copier `composer.json` et `composer.lock` avant le reste du code** permet de profiter du cache de Docker : chaque instruction crée une couche, réutilisée tant que l'instruction et les fichiers copiés ne changent pas. Les dépendances changent rarement, le code souvent. Ainsi, quand je modifie seulement le code, la couche `RUN composer install` est réutilisée, et seules les couches à partir de `COPY . .` sont reconstruites. Je l'ai mesuré en partie 5 : après modification d'une vue, la construction prend 18 s et `composer install` reste en cache ; après modification de `composer.json`, elle prend 28 s, car `composer install` est réexécuté.
- **À la deuxième construction sans modification**, toutes les étapes de `[2/13]` à `[13/13]` sont marquées `CACHED` : Docker ne réexécute rien et réutilise les couches existantes. La construction ne prend que **6 secondes**, contre **2 min 24** pour la première.
- **Apache sert `public/` et pas la racine**, pour appliquer la règle de la séance 3 : seuls le point d'entrée et les fichiers destinés au navigateur sont accessibles. Je l'ai vérifié : `/composer.json` et `/data/pret.sqlite` répondent 404, alors qu'ils existent bien dans le conteneur. Si la racine était servie, n'importe qui pourrait télécharger la base, la configuration ou le code source.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse :
- **La configuration vient de l'environnement plutôt que du code**, pour que le même code fonctionne partout sans modification : sur ma machine avec `php -S` (valeur par défaut), dans Docker (valeur donnée par `docker-compose.yml`), et demain sur un serveur. C'est celui qui lance l'application qui choisit la configuration, pas le développeur qui écrit le code. Cela évite aussi d'écrire dans les fichiers versionnés des valeurs propres à une machine ou des secrets (mots de passe), qui seraient alors publiés sur GitHub.
- **`docker compose down`** arrête et supprime les conteneurs et le réseau, mais **garde les volumes** : au prochain `up`, la base est retrouvée avec ses données. **`docker compose down -v`** supprime **en plus** les volumes nommés déclarés dans le fichier : toutes les données sont perdues, et la base est recréée au démarrage suivant. Dans mes logs, `down -v` affiche bien `Volume seance-06_donnees Removed`.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :
- **Où Docker stocke-t-il le volume ?** `docker volume inspect seance-06_donnees` indique `"Mountpoint": "/var/lib/docker/volumes/seance-06_donnees/_data"` : c'est un dossier de ma machine, géré par Docker (il faut les droits administrateur pour y accéder directement). Le volume a été créé le 30/12/2026 à 16:04, avec le pilote `local`, et Compose l'a étiqueté avec le nom du projet (`seance-06`) et du volume (`donnees`).
- **Quelles données méritent un volume ?** Les données qui doivent survivre à la suppression ou à la reconstruction du conteneur, et qui changent pendant que l'application tourne :
  - la **base de données** `pret.sqlite` : les équipements et les prêts enregistrés ;
  - le **journal des erreurs** `erreurs.log` du défi C de la séance 5, utile pour comprendre une panne passée.
  Ils sont tous les deux dans `data/`, déjà monté sur le volume. En revanche, le **code**, les **vues** et `vendor/` n'ont pas besoin de volume : ils sont dans l'image et ne changent qu'en reconstruisant celle-ci.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : Si `COPY composer.json composer.lock ./` et `RUN composer install` venaient après `COPY . .`, la moindre modification de code (une vue, un contrôleur) changerait la couche `COPY . .`. Toutes les couches suivantes seraient alors reconstruites, **y compris `composer install`** : les dépendances seraient téléchargées et installées à nouveau à chaque modification, même si elles n'ont pas changé. Chaque construction prendrait au moins le temps de mon test avec `composer.json` modifié (28 s au lieu de 18 s), et beaucoup plus avec de nombreuses dépendances. En plaçant d'abord les fichiers qui changent rarement (les dépendances), puis ceux qui changent souvent (le code), on profite au maximum du cache.

---

## 3\. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Image `seance-06-web` construite en 18 s (couches 2 à 9 en cache), volume `seance-06_donnees` créé, application accessible | Oui |
| Logs du premier démarrage : création de la base | `Première exécution : création de la base`, puis `Base créée : 4 équipements` | Oui |
| Logs d'un second démarrage : pas de recréation | Après `down` puis `up` : aucun message « Première exécution », Apache démarre directement | Oui : `entrypoint.sh` trouve le fichier de la base dans le volume et ne lance pas `init.php` |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Oui, le prêt est toujours affiché sur `/equipements/3` | Oui : la base est dans le volume, qui survit à la suppression du conteneur |
| `docker compose down -v` puis `docker compose up` : état de la base | Volume supprimé puis recréé, « Première exécution : création de la base » dans les logs, prêt disparu : base de départ avec 4 équipements | Oui : `-v` supprime aussi le volume |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Fonctionne : `DB_FILE` n'est pas défini, donc `config.php` utilise `data/pret.sqlite` de ma machine ; mêmes codes HTTP (404, 405) après la correction de `erreur()` | Oui |
| `php tests/modeles.php` sur la machine hôte | 20 tests réussis | Oui |

![Application servie par le conteneur sur le port 8080](captures/application-8080.png)

![Logs du premier démarrage : création de la base](captures/logs-premier-demarrage.png)

---

## 4\. Expériences A et B (parties 4 et 5\)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
  - **Avec le volume** : prêt créé, puis `docker compose down` et `docker compose up -d` : le prêt est **toujours présent**, et les logs n'affichent pas « Première exécution » : la base a été retrouvée dans le volume `seance-06_donnees`.
  - **Avec `docker compose down -v`** : le volume est supprimé (`Volume seance-06_donnees Removed`), puis recréé vide au `up -d` (`Volume seance-06_donnees Created`). L'entrée affiche « Première exécution : création de la base » puis « Base créée : 4 équipements » : la base est revenue à son état de départ et le prêt a disparu.
  - **Sans volume** (lignes `volumes` en commentaire) : prêt créé, puis `docker compose down` et `docker compose up -d` : le prêt **a disparu** et les logs affichent de nouveau « Première exécution : création de la base ». Sans volume, la base est écrite dans le conteneur lui-même, et `down` supprime le conteneur avec ses données. Le volume `seance-06_donnees` n'a pas été supprimé pour autant : une fois les lignes rétablies, le conteneur a retrouvé la base qu'il contenait.  
- **Expérience B : durée de la 2e construction sans modification** : **6,0 s** (`real 0m5,975s`), contre 2 min 24 pour la première construction. Toutes les étapes de `[2/13]` à `[13/13]` sont marquées `CACHED` : Docker ne réexécute rien, il réutilise les couches existantes. Le temps restant correspond à la lecture des métadonnées et à l'export de l'image.
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
  - **Une vue modifiée** (`app/Views/accueil.php`) : **18,1 s**. Les étapes 2 à 9 restent `CACHED`, y compris `composer install`. Sont recalculées : `[10/13] COPY . .` (la vue est copiée à cette étape), puis toutes les suivantes, `[11/13] composer dump-autoload`, `[12/13] COPY entrypoint.sh` et `[13/13] chmod`. Quand une couche change, toutes celles qui viennent après sont reconstruites, même si leur instruction n'a pas changé.
  - **`composer.json` modifié** (ajout d'une description) : **28,1 s**. Les étapes 2 à 7 restent `CACHED`. Sont recalculées à partir de `[8/13] COPY composer.json composer.lock ./`, donc aussi `[9/13] composer install` (7,4 s), puis 10 à 13. Modifier les dépendances coûte plus cher que modifier le code.
- **Expérience B : taille de l'image et couche la plus lourde** : l'image `pret-materiel` occupe **775 Mo** sur le disque (196 Mo compressés). La couche la plus lourde (`docker history`) fait **365 Mo** : c'est un `RUN apt-get update; apt-get install…` de l'image de base `php:8.3-apache`, qui installe les bibliothèques du système. Parmi les couches de mon Dockerfile, la plus lourde est l'installation de `git` et `unzip` (**38 Mo**), puis Composer (3,86 Mo). Le code de l'application (`COPY . .`) ne pèse que 168 ko et Flight 492 ko : presque tout le poids vient du système et des outils, pas de l'application.

---

## 5\. Journal IA

### Échange n° 1

- **Partie / niveau** : Mise en place et partie 1 (premiers conteneurs), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : copie de la séance 5, puis les sept commandes Docker du TP lancées seule
- **Prompt envoyé** : demande d'aide pour interpréter les sorties et répondre aux questions (`--rm`, `-v`, version de PHP)
- **Réponse retenue (résumé)** : interprétation de chaque commande, option `--user "$(id -u):$(id -g)"` pour que `vendor/` ne soit pas créé par root, découverte du conteneur `phpmyadmin` qui occupait déjà le port 8080
- **Réponse rejetée ou modifiée, avec la raison** : j'avais inséré le tableau des commandes au milieu du tableau des étapes, ce qui cassait l'affichage : je l'ai déplacé dans une section à part
- **Vérification effectuée (documentation, test, relecture du code)** : `ls -ld vendor` (propriétaire `carole`), 20 tests réussis avec le PHP 8.3.38 du conteneur, `docker stop phpmyadmin`
- **Apprentissage (une phrase, avec vos mots)** : un conteneur embarque sa propre version de PHP, et `-v` lui donne accès à mes vrais fichiers.

### Échange n° 2

- **Partie / niveau** : Partie 2 (Dockerfile), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : aucun essai écrit
- **Prompt envoyé** : demande des fichiers et des trous du Dockerfile
- **Réponse retenue (résumé)** : `php`, `public`, `application`, `install`, `80` et `/usr/local/bin/entrypoint.sh`, `.dockerignore` (avec `data/*.log` en plus). L'IA a construit l'image sur une copie et découvert un bug : sous Apache, les pages 404 et 405 étaient renvoyées avec le code 200 ; correction dans `erreur()` avec `ob_start()`. Usage au-delà du niveau 1 (fichiers fournis), je le signale.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : construction (2 min 24), `docker run -p 8080:80`, codes vérifiés avec `curl` (404 sur `/composer.json` et `/data/pret.sqlite`, 405 avec `Allow`)
- **Apprentissage (une phrase, avec vos mots)** : tester dans l'environnement réel (Apache) révèle des défauts que le serveur de développement cachait.

### Échange n° 3

- **Partie / niveau** : Partie 3 (Compose et configuration), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : aucun essai écrit
- **Prompt envoyé** : demande de `docker-compose.yml` et de la modification de `config.php`
- **Réponse retenue (résumé)** : service `web`, port `8080:80`, variable `DB_FILE`, volume `donnees` ; `getenv('DB_FILE') ?: chemin par défaut`, en gardant le `if (!defined(...))` pour les tests. Usage limite pour le niveau 2, je le signale.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : `up --build`, prêt créé, `down` puis `up` (prêt conservé, pas de recréation de la base), `down -v` (base recréée), application et 20 tests sans Docker
- **Apprentissage (une phrase, avec vos mots)** : la configuration passée par l'environnement permet au même code de fonctionner avec ou sans Docker.

### Échange n° 4

- **Partie / niveau** : Parties 4 et 5 (expériences A et B), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : expériences faites seule : avec et sans volume, `docker volume inspect`, quatre constructions, `docker history`
- **Prompt envoyé** : demande d'aide pour interpréter les résultats et rédiger les sections du journal
- **Réponse retenue (résumé)** : explication des couches recalculées (à partir de `COPY . .` pour une vue, de `COPY composer.json` pour les dépendances), couche la plus lourde (365 Mo, venant de l'image de base), rôle du volume
- **Réponse rejetée ou modifiée, avec la raison** : aucune ; j'avais moi-même remarqué que, sans volume, le prêt disparaissait après `down`
- **Vérification effectuée (documentation, test, relecture du code)** : durées mesurées avec `time` (6 s, 18 s, 28 s), `git diff` vide après avoir rétabli le volume
- **Apprentissage (une phrase, avec vos mots)** : quand une couche change, toutes les suivantes sont reconstruites : il faut mettre en premier ce qui change rarement.

### Échange n° 5

- **Partie / niveau** : Partie 6, défi D (mode développement), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : choix du défi D
- **Prompt envoyé** : demande d'un brouillon de `docker-compose.override.yml`
- **Réponse retenue (résumé)** : montage de `app/`, `config/` et `public/` seulement, pour ne pas masquer `vendor/` ni la base du volume ; fichier chargé automatiquement par Compose ; `-f docker-compose.yml` pour l'ignorer
- **Réponse rejetée ou modifiée, avec la raison** : aucune, chaque choix est justifié en section 7
- **Vérification effectuée (documentation, test, relecture du code)** : `docker compose config` (fusion des montages), modification d'une vue visible sans reconstruire, routes inchangées, override absent de l'image
- **Apprentissage (une phrase, avec vos mots)** : un fichier override sépare la configuration de développement de celle de production, sans dupliquer le fichier principal.

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Avertissement : `Composer could not detect the root package (etu/pret-materiel) version, defaulting to '1.0.0'` | Le dossier monté ne contient pas de dépôt git (le `.git` est à la racine du dépôt, pas dans `seance-06/`) et `composer.json` n'a pas de champ `version` | Aucune : c'est un simple avertissement, sans conséquence sur l'installation | — |
| Port 8080 déjà occupé (visible dans `docker ps -a`) | Un conteneur `phpmyadmin` d'un autre projet publie déjà le port 8080 | `docker stop phpmyadmin` pendant la séance | Vérifier les ports utilisés avec `docker ps` avant de publier un port |
| Aucun message : sous Apache (conteneur), `/equipements/abc` et `POST /equipements` répondaient **200** avec la page « Erreur 404 » ou « Erreur 405 » ; avec `php -S`, les codes étaient corrects | Dans `erreur()`, `afficher()` faisait des `echo` : sous Apache, le premier `echo` envoie immédiatement les en-têtes avec le code 200, avant que `Flight::stop()` ne fixe le bon code. Le serveur `php -S` envoie les en-têtes plus tard, ce qui cachait le défaut depuis la séance 5 | `ob_start()` avant `afficher()`, puis `Flight::response()->status($code)->write(ob_get_clean())` | Tester l'application dans l'environnement réel (Apache) et vérifier les codes avec `curl -i` |
| Avertissement `AH00558: apache2: Could not reliably determine the server's fully qualified domain name` | Apache n'a pas de directive `ServerName` | Aucune : sans conséquence | — |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** : D, mode développement
- **Démarche suivie** :
  - Fichier `docker-compose.override.yml` : Compose le charge automatiquement avec `docker-compose.yml` et fusionne les deux (vérifié avec `docker compose config`). Le fichier de base reste celui de la « production ».
  - Montage (*bind mount*) des trois dossiers de code qui changent souvent : `app/`, `config/` et `public/`. Le conteneur lit directement les fichiers de ma machine.
  - Pas de montage de tout le projet (`.:/var/www/html`) : il masquerait le `vendor/` de l'image et le dossier `data/` du volume.
  - Les montages s'ajoutent au volume `donnees`, qui est conservé.
  - `.dockerignore` exclut déjà `docker-compose*.yml` : l'override n'entre pas dans l'image.
- **Résultat** : après une modification de `app/Views/accueil.php`, un simple rechargement de la page affiche la nouvelle version, sans reconstruire l'image (au lieu de 18 s de construction mesurées en partie 5, plus le redémarrage). Toutes les routes gardent leurs codes. `docker compose -f docker-compose.yml up` démarre sans les montages, avec seulement le code de l'image.
- **Limites constatées** :
  - Une modification de `composer.json` ou du `Dockerfile` demande toujours de reconstruire l'image (`docker compose up --build`).
  - Ce mode ne doit pas être utilisé en production : le code exécuté n'est plus celui de l'image, et toute modification de la machine hôte est immédiatement visible.
  - Le fichier est chargé automatiquement : il faut penser à utiliser `-f docker-compose.yml` pour tester l'image réelle.
  - OPcache peut retarder la prise en compte d'une modification de quelques secondes.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre une image et un conteneur**

- Image Docker : c'est un modèle qui contient les éléments nécessaires pour exécuter une application.
- Conteneur Docker : c'est une instance de l'image qui est lancée et qui exécute l'application.

**2\. Rôle d'un volume et exemple de donnée à y placer**

Un volume permet de conserver les données même si le conteneur est supprimé ou recréé.
Exemple : les données d'une base de données MySQL ou MongoDB.

**3\. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

Parce que Docker utilise un système de cache pour éviter de reconstruire les instructions qui n'ont pas changé. Si une instruction change, les instructions suivantes peuvent devoir être reconstruites.
Exemple : installer les dépendances avant de copier les fichiers sources permet de réutiliser le cache lorsque seul le code change.

**4\. Pourquoi lire la configuration dans les variables d'environnement ?**

Pour séparer la configuration du code source et pouvoir modifier les paramètres selon l'environnement (développement, test ou production) sans modifier le code.

**5\. À quoi sert un fichier `.dockerignore` ?**

Il permet d'exclure certains fichiers et dossiers lors de la construction de l'image Docker.
Exemple : `node_modules/`, `.git/` ou les fichiers temporaires.
Cela permet de réduire la taille du contexte de construction et d'accélérer la création de l'image.

**6\. Un avantage et une limite de Docker pour un projet d'étudiant**

- Avantage : Docker permet d'avoir le même environnement de travail sur plusieurs ordinateurs et évite certains problèmes de compatibilité.
- Limite : Docker demande un apprentissage supplémentaire et peut consommer des ressources de l'ordinateur.

---

## 9\. Bilan

- **Une notion maintenant claire** : la différence entre une image (le modèle, construit une fois avec `docker build`) et un conteneur (une instance de l'image, créée et supprimée à volonté), et le rôle du volume, qui garde les données quand le conteneur est supprimé.
- **Une notion encore floue** : le cache des couches et les droits des fichiers dans un conteneur : pourquoi `vendor/` aurait appartenu à root, et pourquoi la base doit appartenir à `www-data`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 60 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. **Un fichier contre un programme** : SQLite est un simple fichier lu directement par PHP ; un serveur (comme PostgreSQL) est un programme séparé, dans son propre conteneur, auquel l'application se connecte par le réseau avec une adresse, un port, un nom d'utilisateur et un mot de passe.
  2. **La configuration** : avec SQLite, seul le chemin du fichier (`DB_FILE`) est nécessaire ; avec un serveur, il faut plusieurs variables d'environnement (hôte, port, nom de la base, utilisateur, mot de passe), et le mot de passe ne doit jamais être écrit dans un fichier versionné.
  3. **Plusieurs utilisateurs en même temps** : un serveur est conçu pour gérer de nombreuses connexions et écritures simultanées, alors que SQLite verrouille tout le fichier pendant une écriture. Il faudra aussi peut-être adapter certaines requêtes propres à SQLite, comme `julianday()` dans `Pret::enRetard()`.
- **Question à poser en début de séance 7** : Comment l'application attend-elle que le conteneur PostgreSQL soit prêt avant de s'y connecter, et comment transmettre son mot de passe sans l'écrire dans `docker-compose.yml` ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☑ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☑ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☑ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☑ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`  
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-06/` du dépôt public  
- [x] Captures dans `journal/seance-06/captures/`  
- [x] Sources placées dans `seance-06/`, commits poussés  
- [x] Tag `seance-06` créé et poussé