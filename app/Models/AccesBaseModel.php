<?php
namespace App\Models;

use PDO;

class AccesBaseModel
{
    public function __construct(private PDO $db) {}
    
    public function getAllCategorie(): array
    {
        $sql = "SELECT id, nom, description, image, ordre FROM categorie ORDER BY ordre ASC, id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllProduit(): array
    {
        $sql = "SELECT p.id, p.id_categorie, p.nom, p.prix, p.image, c.nom AS categorie_nom FROM produit p INNER JOIN categorie c ON c.id = p.id_categorie ORDER BY c.ordre ASC, p.id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
