<?php
/*
 AbstractController - Classe de base pour tous les contrôleurs
 Fournit des méthodes utilitaires communes
*/

namespace StockOFolie\Controllers;

abstract class AbstractController
{

    // Charger une vue avec des données
    protected function render(string $viewPath, array $data = []): void
    {
        // extrait les données pour les rendre accessibles comme variables
        extract($data);

        // construction du chemin absolu vers la vue
        $fullPath = __DIR__ . '/../../views/' . $viewPath;

        // vérif que la vue existe
        if (!file_exists($fullPath)) {
            die("Erreur : La vue '$viewPath' est introuvable.");
        }

        // inclusion de la vue
        require_once $fullPath;
    }

    // Rediriger vers une URL
    protected function redirect(string $ctrl, string $action = 'index'): void
    {
        header("Location: index.php?ctrl=$ctrl&action=$action");
        exit();
    }

    // Vérifier si l'utilisateur est connecté
    protected function checkAuth(): bool
    {
        return isset($_SESSION['user']);
    }

    // Vérifier authentification et rediriger si non connecté
    protected function requireAuth(): void
    {
        if (!$this->checkAuth()) {
            $this->redirect('users', 'login');
        }
    }
}
