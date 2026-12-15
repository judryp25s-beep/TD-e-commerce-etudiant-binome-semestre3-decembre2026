<?php
namespace app\models;

use PDO;

/** Accès à la table categorie : tout le SQL est ici. */
class Categorie
{
    public function __construct(private PDO $db) {}

    public function liste_categories(): array
    {
        return $this->db->query('SELECT * FROM categorie')->fetchAll();
    }
    

    public function produits_par_categorie($id): array
    {
        return $this->db->query('SELECT * FROM produit WHERE categorie_id='. $id)->fetchAll();
    }

    public function fiche_produit($id): array
    {
        return $this->db->query('SELECT * FROM produit WHERE id='. $id)->fetchAll();
    }

}
