<?php
/*
 Modèle ProductModel - gère les requêtes SQL pour les produits
*/

namespace StockOFolie\Models;

use StockOFolie\Config\Db;
use StockOFolie\Entities\Product;
use PDO;

class ProductModel
{

    private PDO $_db;

    public function __construct()
    {
        $this->_db = Db::getInstance();
    }

    // récup tous les produits
    public function findAll(): array
    {
        $query = "SELECT * FROM products ORDER BY prd_designation ASC";
        $result = $this->_db->query($query);
        return $result->fetchAll();
    }

    // récup un produit par son ID - bonus
    public function findById(int $id): array|bool
    {
        $query = "SELECT * FROM products WHERE prd_id = :id";
        $stmt = $this->_db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // ajoute un nouveau produit
    public function add(Product $product): bool|int
    {
        $query = "INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) 
                  VALUES (:ean, :designation, :quantity)";
        $stmt = $this->_db->prepare($query);

        $stmt->bindValue(':ean', $product->getEanCode(), PDO::PARAM_STR);
        $stmt->bindValue(':designation', $product->getDesignation(), PDO::PARAM_STR);
        $stmt->bindValue(':quantity', $product->getQuantity(), PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $this->_db->lastInsertId();
        } else {
            return false;
        }
    }
}
