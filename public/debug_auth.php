<?php
// Script de diagnostic d'authentification

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Config/Db.php';

use StockOFolie\Config\Db;

echo "=== DIAGNOSTIC AUTHENTIFICATION ===\n";

try {
    $db = Db::getInstance();
    echo "1. Connexion BDD : OK\n";

    $email = 'admin@stockofolie.fr';
    $password = 'Password123!';

    echo "2. Test avec Email : '$email'\n";

    $stmt = $db->prepare("SELECT * FROM users WHERE usr_email = :email");
    $stmt->bindValue(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "3. Utilisateur trouvé : OUI\n";
        echo "   ID: " . $user['usr_id'] . "\n";
        echo "   Email BDD: " . $user['usr_email'] . "\n";
        echo "   Hash BDD: " . $user['usr_password'] . "\n";

        echo "4. Test password_verify('$password', HASH)...\n";
        $verify = password_verify($password, $user['usr_password']);

        if ($verify) {
            echo "   RÉSULTAT : ✅ SUCCÈS - Le mot de passe correspond.\n";
        } else {
            echo "   RÉSULTAT : ❌ ÉCHEC - Le mot de passe ne correspond pas au hash.\n";
            echo "   Hash attendu pour '$password': " . password_hash($password, PASSWORD_DEFAULT) . "\n";
        }

    } else {
        echo "3. Utilisateur trouvé : NON\n";
        echo "   Aucun utilisateur avec cet email en base.\n";

        // Lister les utilisateurs existants pour aider
        echo "   Utilisateurs en base :\n";
        $stmtList = $db->query("SELECT usr_id, usr_email FROM users LIMIT 5");
        while ($row = $stmtList->fetch(PDO::FETCH_ASSOC)) {
            echo "   - [" . $row['usr_id'] . "] " . $row['usr_email'] . "\n";
        }
    }

} catch (Exception $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
}
