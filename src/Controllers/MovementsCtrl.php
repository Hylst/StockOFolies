<?php
/*
 Controller MovementsCtrl - gère les mouvements de stock
 create() = affiche le formulaire de saisie de mouvement
*/

namespace StockOFolie\Controllers;

use StockOFolie\Models\MovementModel;
use StockOFolie\Models\ProductModel;

class MovementsCtrl
{

    // afficher le formulaire de saisie de mouvement
    public function create()
    {
        // vérif si connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?ctrl=users&action=login');
            exit();
        }

        $arrErrors = [];
        $productModel = new ProductModel();

        // récup tous les produits pour le select
        $products = $productModel->findAll();

        // si formulaire soumis
        if (count($_POST) > 0) {

            $productId = $_POST['prd_id'] ?? '';
            $quantity = $_POST['mvt_quantity'] ?? '';
            $type = $_POST['mvt_type'] ?? '';

            // validation basique
            if ($productId == '') {
                $arrErrors['prd_id'] = "Le produit est obligatoire";
            }

            if ($quantity == '' || !is_numeric($quantity)) {
                $arrErrors['mvt_quantity'] = "La quantité doit être un nombre";
            } elseif ($quantity <= 0) {
                $arrErrors['mvt_quantity'] = "La quantité doit être positive";
            }

            if ($type == '') {
                $arrErrors['mvt_type'] = "Le type de mouvement est obligatoire";
            }

            // si pas d'erreur, on enregistre
            if (count($arrErrors) == 0) {

                $movementModel = new MovementModel();

                // données du mouvement
                $movementData = [
                    'mvt_quantity' => (int) $quantity,
                    'mvt_type' => $type,
                    'mvt_date' => date('Y-m-d H:i:s'),
                    'prd_id' => (int) $productId,
                    'usr_id' => $_SESSION['user']['usr_id']
                ];

                // ajout en BDD
                $movementModel->add($movementData);

                // redirection vers la liste des mouvements
                header('Location: index.php?ctrl=movements&action=list');
                exit();
            }
        }

        // inclusion de la vue
        require_once __DIR__ . '/../../views/movements/create.php';
    }

    // afficher la liste des mouvements avec filtrage
    public function list()
    {
        // vérif si connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?ctrl=users&action=login');
            exit();
        }

        $movementModel = new MovementModel();
        $productModel = new ProductModel();

        // récup tous les produits pour le filtre
        $products = $productModel->findAll();

        // récup les filtres
        $dateDebut = $_GET['date_debut'] ?? null;
        $dateFin = $_GET['date_fin'] ?? null;
        $productId = isset($_GET['prd_id']) && $_GET['prd_id'] != '' ? (int) $_GET['prd_id'] : null;

        // récup mouvements (filtrés ou tous)
        if ($dateDebut || $dateFin || $productId) {
            $movements = $movementModel->findFiltered($dateDebut, $dateFin, $productId);
        } else {
            $movements = $movementModel->findAll();
        }

        // inclusion de la vue
        require_once __DIR__ . '/../../views/movements/list.php';
    }
}
