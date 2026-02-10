<?php
/*
 Modèle UserModel - gère les requêtes SQL pour les utilisateurs
 Pas de méthodes add/update/delete car pas de gestion users dans l'app
*/

namespace StockOFolie\Models;

use StockOFolie\Config\Db;
use PDO;

class UserModel
{

    private PDO $_db;

    public function __construct()
    {
        // récup la connexion unique
        $this->_db = Db::getInstance();
    }

    // récup un utilisateur par son email (pour la connexion)
    public function findByEmail(string $email): array|bool
    {
        $query = "SELECT * FROM users WHERE usr_email = :email";
        $stmt = $this->_db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
}
