<?php
/*
 Modèle CategoryModel - gère les requêtes SQL pour les catégories
 Hérite de la connexion PDO via getInstance
*/

namespace StockOFolie\Models;

use StockOFolie\Config\Db;
use StockOFolie\Entities\Category;
use PDO;

class CategoryModel
{

    private PDO $_db;

    public function __construct()
    {
        // récup la connexion unique
        $this->_db = Db::getInstance();
    }

    // récup toutes les catégories
    public function findAll(): array
    {
        $query = "SELECT * FROM categories ORDER BY ctg_name ASC";
        $result = $this->_db->query($query);
        return $result->fetchAll();
    }

    // récup une catégorie par son ID - bonus
    public function findById(int $id): array|bool
    {
        $query = "SELECT * FROM categories WHERE ctg_id = :id";
        $stmt = $this->_db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // ajouter une nouvelle catégorie
    public function add(Category $category): bool|int
    {
        $query = "INSERT INTO categories (ctg_name, ctg_parent_id) VALUES (:name, :parent_id)";
        $stmt = $this->_db->prepare($query);

        $stmt->bindValue(':name', $category->getName(), PDO::PARAM_STR);
        $stmt->bindValue(':parent_id', $category->getParentId(), PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $this->_db->lastInsertId();  // return ID créé
        } else {
            return false;
        }
    }
}
