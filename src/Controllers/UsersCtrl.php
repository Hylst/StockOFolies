<?php
/*
 Controller UsersCtrl - gère l'authentification des utilisateurs
 login() = affiche le formulaire de connexion
 loginProcess() = traite la soumission du formulaire
 logout() = déconnexion
*/

namespace StockOFolie\Controllers;

use StockOFolie\Models\UserModel;
use StockOFolie\Entities\User;

class UsersCtrl
{

    // afficher le formulaire de connexion
    public function login()
    {
        // si déjà connecté, on redirige vers l'accueil
        if (isset($_SESSION['user'])) {
            header('Location: index.php?ctrl=home&action=index');
            exit();
        }

        // inclusion de la vue
        require_once __DIR__ . '/../../views/users/login.php';
    }

    // traiter la soumission du formulaire de connexion
    public function loginProcess()
    {
        $arrErrors = [];

        // si formulaire soumis
        if (count($_POST) > 0) {

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // validation basique
            if ($email == '') {
                $arrErrors['email'] = "L'email est obligatoire";
            }

            if ($password == '') {
                $arrErrors['password'] = "Le mot de passe est obligatoire";
            }

            // si pas d'erreur, on vérifie en BDD
            if (count($arrErrors) == 0) {

                $userModel = new UserModel();
                $userData = $userModel->findByEmail($email);

                // si utilisateur trouvé
                if ($userData) {

                    // vérif du mot de passe hashé (bcrypt)
                    if (password_verify($password, $userData['usr_password'])) {

                        // connexion réussie, on stocke en session
                        $_SESSION['user'] = [
                            'usr_id' => $userData['usr_id'],
                            'usr_firstname' => $userData['usr_firstname'],
                            'usr_lastname' => $userData['usr_lastname'],
                            'usr_email' => $userData['usr_email'],
                            'usr_admin' => $userData['usr_admin']
                        ];

                        // redirection vers l'accueil
                        header('Location: index.php?ctrl=home&action=index');
                        exit();

                    } else {
                        $arrErrors['general'] = "Email ou mot de passe incorrect";
                    }

                } else {
                    $arrErrors['general'] = "Email ou mot de passe incorrect";
                }
            }
        }

        // si erreurs, on réaffiche le formulaire avec les erreurs
        require_once __DIR__ . '/../../views/users/login.php';
    }

    // déconnexion
    public function logout()
    {
        // destruction de la session
        session_destroy();

        // redirection vers le formulaire de connexion
        header('Location: index.php?ctrl=users&action=login');
        exit();
    }
}
