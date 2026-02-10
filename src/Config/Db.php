<?php
/*
 Classe Db - Connexion singleton à la BDD
 Inspirée du MotherModel du blog exemple
 Utilise PDO pour se connecter à la BDD stockofolies (+s pour faire la diff avec base d'hier)
 */

namespace StockOFolie\Config;

use PDO;
use PDOException;

class Db
{

    // instance unique de PDO (Singleton)
    private static ?PDO $_instance = null;

    // récup l'instance uniqeu de connexion PDO 
    public static function getInstance(): PDO
    {

        // si pas encore d'instance, on la crée
        if (self::$_instance === null) {

            try {
                // params de connexion en attendant un .env via dep dotenv
                $host = 'localhost';
                $dbname = 'stockofolies';
                $user = 'root';
                $password = '';

                // Création de la connexion PDO
                self::$_instance = new PDO(
                    "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
                    $user,
                    $password,
                    array(
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // fetch en tablaeu asso par défaut
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION  // active les exception spour les erreurs
                    )
                );

                // echo "onnexion BDD réussie !<br>";

            } catch (PDOException $e) {
                // en cas d'erreur de connexion
                die("Erreur connexion BDD : " . $e->getMessage());
            }
        }

        // retourne l'instance unique
        return self::$_instance;
    }

}
