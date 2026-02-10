-- Script de correction des mots de passe
-- Génère un nouveau hash bcrypt pour Password123!
-- Hash généré avec PHP : password_hash('Password123!', PASSWORD_DEFAULT)

USE stockofolies;

-- Mise à jour de tous les utilisateurs avec le bon hash
-- Ce hash correspond à 'Password123!' (généré avec password_hash PHP)
UPDATE users SET usr_password = '$2y$12$a8/H7GjN9goO.T4XB66nO.JPYn8/uq/mWt7Angz.kr1GM9PdKUbgO';

-- Vérification
SELECT usr_id, usr_email, usr_firstname, usr_lastname, 
       LEFT(usr_password, 20) as password_hash_debut
FROM users;
