<?php
namespace app\Models;

use PDO;

/** Accès à la table categorie : tout le SQL est ici. */
class categorie
{
    public function __construct(private PDO $db) {}

    public function liste_categories(): array
    {
        return $this->db->query('SELECT * FROM categorie')->fetchAll();
    }

}
