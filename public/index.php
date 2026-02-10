<?php
// 1. Démarrage de la session
session_start();

// 2. Autoloader de Composer (gère tous les namespaces automatiquement)
require_once __DIR__ . '/../vendor/autoload.php';

// 3. Récup des paramètres de navigation dans l'URL
// ctrl   = quel controller on veut (ex: home, products, categories)
// action = quelle méthode appeler (ex: index, list, create)
$ctrl = $_GET['ctrl'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// 4. On prépare le nom complet du controller (avec son namespace)
// ucfirst() met la 1ère lettre en majuscule pour correspondre à la classe
$strCtrlName = 'StockOFolie\\Controllers\\' . ucfirst($ctrl) . 'Ctrl';

// 5. Est-ce que ce controller existe ?
if (class_exists($strCtrlName)) {

    // On instancie l'objet du controller
    $objCtrl = new $strCtrlName();

    // 6. Est-ce que la méthode (action) existe dans ce controller ?
    if (method_exists($objCtrl, $action)) {
        // Trop bien, on lance l'action !
        $objCtrl->$action();
    } else {
        // Oups, méthode pas trouvée dans la classe
        echo "❌ Erreur : L'action '$action' n'existe pas dans le controller $ctrl";
    }

} else {
    // Si l'URL demande un truc qui n'existe pas
    echo "❌ Erreur : Le controller '$strCtrlName' est introuvable";
}
