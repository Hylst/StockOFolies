<?php
/*
 Modèle MovementModel - gère les requêtes SQL pour les mouvements de stock
*/

namespace StockOFolie\Models;

use StockOFolie\Config\Db;
use PDO;

class MovementModel
{

    private PDO $_db;

    public function __construct()
    {
        // récup la connexion unique
        $this->_db = Db::getInstance();
    }

    // récup tous les mouvements avec infos produit et user
    public function findAll(): array
    {
        $query = "
            SELECT 
                m.mvt_id,
                m.mvt_quantity,
                m.mvt_type,
                m.mvt_datetime,
                p.prd_designation,
                u.usr_firstname,
                u.usr_lastname
            FROM movements m
            INNER JOIN products p ON m.mvt_product_id = p.prd_id
            INNER JOIN users u ON m.mvt_user_id = u.usr_id
            ORDER BY m.mvt_datetime DESC
        ";

        $stmt = $this->_db->query($query);
        return $stmt->fetchAll();
    }

    // ajouter un mouvement
    public function add(array $data): void
    {
        $query = "
            INSERT INTO movements (mvt_quantity, mvt_type, mvt_datetime, mvt_product_id, mvt_user_id)
            VALUES (:quantity, :type, :date, :prd_id, :usr_id)
        ";

        $stmt = $this->_db->prepare($query);
        $stmt->bindValue(':quantity', $data['mvt_quantity'], PDO::PARAM_INT);
        $stmt->bindValue(':type', $data['mvt_type'], PDO::PARAM_STR);
        $stmt->bindValue(':date', $data['mvt_date'], PDO::PARAM_STR);
        $stmt->bindValue(':prd_id', $data['prd_id'], PDO::PARAM_INT);
        $stmt->bindValue(':usr_id', $data['usr_id'], PDO::PARAM_INT);
        $stmt->execute();
    }

    // récup mouvements filtrés par date et/ou produit
    public function findFiltered(?string $dateDebut, ?string $dateFin, ?int $productId): array
    {
        $query = "
            SELECT 
                m.mvt_id,
                m.mvt_quantity,
                m.mvt_type,
                m.mvt_datetime,
                p.prd_designation,
                u.usr_firstname,
                u.usr_lastname
            FROM movements m
            INNER JOIN products p ON m.mvt_product_id = p.prd_id
            INNER JOIN users u ON m.mvt_user_id = u.usr_id
            WHERE 1=1
        ";

        // filtres dynamiques
        if ($dateDebut) {
            $query .= " AND DATE(m.mvt_datetime) >= :date_debut";
        }
        if ($dateFin) {
            $query .= " AND DATE(m.mvt_datetime) <= :date_fin";
        }
        if ($productId) {
            $query .= " AND m.mvt_product_id = :prd_id";
        }

        $query .= " ORDER BY m.mvt_datetime DESC";

        $stmt = $this->_db->prepare($query);

        if ($dateDebut) {
            $stmt->bindValue(':date_debut', $dateDebut, PDO::PARAM_STR);
        }
        if ($dateFin) {
            $stmt->bindValue(':date_fin', $dateFin, PDO::PARAM_STR);
        }
        if ($productId) {
            $stmt->bindValue(':prd_id', $productId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }
}
