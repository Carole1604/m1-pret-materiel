
# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU003186 |
| **Système** (Windows, macOS, Linux et version) | Linux Mint 22.1  |
| **Méthode d'installation** | Gestionnaire de paquets APT |
| **Durée de l'installation** | 10 min|


## Résultats des tests


**Test 1, `php -v` :**

PHP 8.3.6 (cli) (built: Dec 17 2026 16:03:43) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.3.6, Copyright (c) Zend Technologies
    with Zend OPcache v8.3.6, Copyright (c), by Zend Technologies

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

PHP 8.3.6 fonctionne
SQLite OK : Aina 


**Test 4, serveur intégré** (fonctionne : oui ou non) :

Oui. `php -S localhost:8000` a démarré et la page http://localhost:8000 affiche le titre « Bonjour depuis PHP 8.3.6 ». 


## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Le test 2 n'affiche que mbstring | Le paquet php8.3-sqlite3 n'était pas installé | sudo apt install php8.3-sqlite3 , puis nouveau test 2 réussi | 


## Usage de l'IA (si utilisée)
 - **Prompt envoyé :** sortie de `php -v` et du test 2 où seule `mbstring` apparaissait, avec une demande d'aide.
- **Réponse retenue :** PHP 8.3.6 était conforme, mais le paquet `php8.3-sqlite3` manquait.
- **Vérification effectuée :** nouveau test 2 (trois extensions), `php test.php` (« SQLite OK : Aina ») et affichage de la page du serveur intégré.

