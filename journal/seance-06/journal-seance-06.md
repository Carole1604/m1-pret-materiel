# Journal de la séance 6 : Docker

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003186 |
| **Nom et prénom** | RANDRIANARISOA Tsirofotia Carole Michella |
| **Date** | 30/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/Carole1604/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** |  |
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
|  | 3 |  |  |  |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |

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
- **Copier `composer.json` et `composer.lock` avant le reste du code** permet de profiter du cache de Docker : chaque instruction crée une couche, réutilisée tant que l'instruction et les fichiers copiés ne changent pas. Les dépendances changent rarement, le code souvent. Ainsi, quand je modifie seulement le code, la couche `RUN composer install` est réutilisée, et seules les couches à partir de `COPY . .` sont reconstruites.
- **À la deuxième construction sans modification**, toutes les couches sont marquées `CACHED` : Docker ne réexécute rien, et la construction ne prend que quelques secondes.
- **Apache sert `public/` et pas la racine**, pour appliquer la règle de la séance 3 : seul le point d'entrée et les fichiers destinés au navigateur sont accessibles. Je l'ai vérifié : `/composer.json` et `/data/pret.sqlite` répondent 404, alors qu'ils existent bien dans le conteneur. Si la racine était servie, n'importe qui pourrait télécharger la base, la configuration ou le code source.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse :

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse :

---

## 3\. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `docker compose up --build` : application accessible sur `http://localhost:8080` |  |  |
| Logs du premier démarrage : création de la base |  |  |
| Logs d'un second démarrage : pas de recréation |  |  |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? |  |  |
| `docker compose down -v` puis `docker compose up` : état de la base |  |  |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) |  |  |
| `php tests/modeles.php` sur la machine hôte |  |  |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Fonctionne, mêmes codes HTTP (404, 405) après la correction de `erreur()` | Oui |
| `php tests/modeles.php` sur la machine hôte | 20 tests réussis | Oui |

---

## 4\. Expériences A et B (parties 4 et 5\)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :  
- **Expérience B : durée de la 2e construction sans modification** :  
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :  
- **Expérience B : taille de l'image et couche la plus lourde** :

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
| Avertissement : `Composer could not detect the root package (etu/pret-materiel) version, defaulting to '1.0.0'` | Le dossier monté ne contient pas de dépôt git (le `.git` est à la racine du dépôt, pas dans `seance-06/`) et `composer.json` n'a pas de champ `version` | Aucune : c'est un simple avertissement, sans conséquence sur l'installation | — |
| Port 8080 déjà occupé (visible dans `docker ps -a`) | Un conteneur `phpmyadmin` d'un autre projet publie déjà le port 8080 | `docker stop phpmyadmin` pendant la séance | Vérifier les ports utilisés avec `docker ps` avant de publier un port |
| Aucun message : sous Apache (conteneur), `/equipements/abc` et `POST /equipements` répondaient **200** avec la page « Erreur 404 » ou « Erreur 405 » ; avec `php -S`, les codes étaient corrects | Dans `erreur()`, `afficher()` faisait des `echo` : sous Apache, le premier `echo` envoie immédiatement les en-têtes avec le code 200, avant que `Flight::stop()` ne fixe le bon code. Le serveur `php -S` envoie les en-têtes plus tard, ce qui cachait le défaut depuis la séance 5 | `ob_start()` avant `afficher()`, puis `Flight::response()->status($code)->write(ob_get_clean())` | Tester l'application dans l'environnement réel (Apache) et vérifier les codes avec `curl -i` |
| Avertissement `AH00558: apache2: Could not reliably determine the server's fully qualified domain name` | Apache n'a pas de directive `ServerName` | Aucune : sans conséquence | — |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-06/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre une image et un conteneur**

**2\. Rôle d'un volume et exemple de donnée à y placer**

**3\. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

**4\. Pourquoi lire la configuration dans les variables d'environnement ?**

**5\. À quoi sert un fichier `.dockerignore` ?**

**6\. Un avantage et une limite de Docker pour un projet d'étudiant**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`  
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-06/` du dépôt public  
- [ ] Captures dans `journal/seance-06/captures/`  
- [ ] Sources placées dans `seance-06/`, commits poussés  
- [ ] Tag `seance-06` créé et poussé