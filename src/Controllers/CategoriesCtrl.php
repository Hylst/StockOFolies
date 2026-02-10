<?php
/* 
 Controller CategoriesCtrl - gère les actions sur les catégories
 list() = affiche toutes les catégories
 create() = formulaire + traitement pour ajouter une catégorie
*/

namespace StockOFolie\Controllers;

use StockOFolie\Models\CategoryModel;
use StockOFolie\Entities\Category;

class CategoriesCtrl extends AbstractController
{

    // affiche liste des catégories
    public function list()
    {
        $categoryModel = new CategoryModel();
        $arrCategories = $categoryModel->findAll();

        // transforme les résultats en objets Category
        $categories = [];
        foreach ($arrCategories as $data) {
            $category = new Category();
            $category->hydrate($data);
            $categories[] = $category;
        }

        // inclusion de la vue
        $this->render('categories/list.php', ['categories' => $categories]);
    }

    // formulaire de création + traitement
    public function create()
    {
        $arrErrors = [];
        $success = false;

        // si formulaire soumis
        if (count($_POST) > 0) {

            $name = $_POST['name'] ?? '';
            $parentId = $_POST['parent_id'] ?? null;

            // Validation
            if ($name == '') {
                $arrErrors['name'] = "Le nom est obligatoire";
            }

            // si pas d'erreur, on enregistre
            if (count($arrErrors) == 0) {

                $category = new Category();
                $category->setName($name);
                $category->setParentId($parentId !== '' ? (int) $parentId : null);

                $categoryModel = new CategoryModel();
                $insertId = $categoryModel->add($category);

                if ($insertId) {
                    $success = true;
                    // redirection vers la liste
                    $this->redirect('categories', 'list');
                } else {
                    $arrErrors['general'] = "Erreur lors de l'ajout";
                }
            }
        }

        // récup toutes les catégories pour le select parent
        $categoryModel = new CategoryModel();
        $arrAllCategories = $categoryModel->findAll();

        // inclusion de la vue
        $this->render('categories/create.php', [
            'arrErrors' => $arrErrors,
            'arrAllCategories' => $arrAllCategories
        ]);
    }
}
