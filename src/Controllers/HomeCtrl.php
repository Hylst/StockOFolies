<?php
// Controller HomeCtrl - page d'accueil

namespace StockOFolie\Controllers;

class HomeCtrl extends AbstractController
{
    public function index()
    {
        $this->render('home/index.php');
    }
}
