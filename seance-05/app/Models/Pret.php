<?php
namespace App\Models;

use App\Core\Database;
use PDOException;

class Pret
{
    public const DUREE_MAX_JOURS = 14; 
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }


    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

        // Prêts non rendus dont la date de retour prévue est dépassée, le plus en retard en premier
    public static function enRetard(?string $aujourdhui = null): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation,
                    CAST(julianday(:aujourdhui) - julianday(prets.date_retour_prevue) AS INTEGER) AS jours_retard
             FROM prets
             JOIN equipements ON equipements.id = prets.equipement_id
             WHERE prets.date_retour_effective IS NULL
               AND prets.date_retour_prevue < :aujourdhui
             ORDER BY prets.date_retour_prevue'
        );
        $stmt->execute([':aujourdhui' => $aujourdhui ?? date('Y-m-d')]);
        return $stmt->fetchAll();
    } 

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['nom_emprunteur'] === '') {
            $erreurs['nom_emprunteur'] = "Le nom de l'emprunteur est obligatoire.";
        }

        if ($valeurs['email'] === '') {
            $erreurs['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        }

        if ($valeurs['date_sortie'] === '') {
            $erreurs['date_sortie'] = "La date de sortie est obligatoire.";
        }
        if ($valeurs['date_retour'] === '') {
            $erreurs['date_retour'] = "La date de retour est obligatoire.";
        }
        if ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== ''
            && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs['date_retour'] = "Le retour prévu ne peut pas être antérieur à la date de sortie.";

        }       
        if (!isset($erreurs['date_sortie']) && !isset($erreurs['date_retour'])) {
            $sortie = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_sortie']);
            $retour = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_retour']);
            if ($sortie && $retour && $sortie->diff($retour)->days > self::DUREE_MAX_JOURS) {
                $erreurs['date_retour'] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX_JOURS . ' jours.';
            }
        }

        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs['equipement'] = "Veuillez choisir un équipement disponible.";
        }

        return $erreurs;

      
    }


    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $stmt->execute([
                ':equipement_id'      => $valeurs['equipement'],
                ':emprunteur'         => $valeurs['nom_emprunteur'],
                ':email'              => $valeurs['email'],
                ':date_sortie'        => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques'          => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $stmt->execute([':id' => $valeurs['equipement']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    public static function rendre(int $id): bool
    {
        $pret = self::trouver($id);
        if ($pret === false || $pret['date_retour_effective'] !== null) {
            return false;
        }

        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id');
            $stmt->execute([':date' => date('Y-m-d'), ':id' => $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
            $stmt->execute([':id' => $pret['equipement_id']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
        return true;
    }
}