<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
   
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }
}