<?php
/*
 Controller ProductsCtrl - gère les actions sur les produits
 list() = affiche tous les produits
 create() = formulaire + traitement pour ajouter un produit
*/

namespace StockOFolie\Controllers;

use StockOFolie\Models\ProductModel;
use StockOFolie\Entities\Product;

class ProductsCtrl
{

    // Afficher la liste des produits
    public function list()
    {
        $productModel = new ProductModel();
        $arrProducts = $productModel->findAll();

        // Transformer en objets Product
        $products = [];
        foreach ($arrProducts as $data) {
            $product = new Product();
            $product->hydrate($data);
            $products[] = $product;
        }

        // Inclusion de la vue
        require_once __DIR__ . '/../../views/products/list.php';
    }

    // Formulaire de création + traitement
    public function create()
    {
        $arrErrors = [];

        // Si formulaire soumis
        if (count($_POST) > 0) {

            $eanCode = $_POST['ean_code'] ?? '';
            $designation = $_POST['designation'] ?? '';
            $quantity = $_POST['quantity'] ?? 0;

            // Validation
            if ($eanCode == '') {
                $arrErrors['ean_code'] = "Le code EAN est obligatoire";
            } elseif (strlen($eanCode) != 13) {
                $arrErrors['ean_code'] = "Le code EAN doit faire 13 caractères";
            }

            if ($designation == '') {
                $arrErrors['designation'] = "La désignation est obligatoire";
            }

            if ($quantity < 0) {
                $arrErrors['quantity'] = "La quantité ne peut pas être négative";
            }

            // Si pas d'erreur, on enregistre
            if (count($arrErrors) == 0) {

                $product = new Product();
                $product->setEanCode($eanCode);
                $product->setDesignation($designation);
                $product->setQuantity((int) $quantity);

                $productModel = new ProductModel();
                $insertId = $productModel->add($product);

                if ($insertId) {
                    // redirection vers la liste
                    header("Location: index.php?ctrl=products&action=list");
                    exit();
                } else {
                    $arrErrors['general'] = "Erreur lors de l'ajout";
                }
            }
        }

        // Inclusion de la vue
        require_once __DIR__ . '/../../views/products/create.php';
    }
}
