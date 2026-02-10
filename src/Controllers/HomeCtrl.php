<?php
// Controller HomeCtrl - page d'accueil

namespace StockOFolie\Controllers;

class HomeCtrl
{
    public function index()
    {
        require_once __DIR__ . '/../../views/home/index.php';
    }
}
