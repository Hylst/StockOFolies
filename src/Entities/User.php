<?php
/*
 Entité User - représente un utilisateur
*/

namespace StockOFolie\Entities;

class User
{

    // Attributs
    private ?int $_id = null;
    private string $_firstname = '';
    private string $_lastname = '';
    private string $_email = '';
    private string $_password = '';
    private bool $_admin = false;

    // Constructeur vide
    public function __construct()
    {
    }

    // === GETTERS / SETTERS ===

    public function getId(): ?int
    {
        return $this->_id;
    }

    public function setId(int $id)
    {
        $this->_id = $id;
    }

    public function getFirstname(): string
    {
        return $this->_firstname;
    }

    public function setFirstname(string $firstname)
    {
        $this->_firstname = trim($firstname);
    }

    public function getLastname(): string
    {
        return $this->_lastname;
    }

    public function setLastname(string $lastname)
    {
        $this->_lastname = trim($lastname);
    }

    public function getEmail(): string
    {
        return $this->_email;
    }

    public function setEmail(string $email)
    {
        $this->_email = trim($email);
    }

    public function getPassword(): string
    {
        return $this->_password;
    }

    public function setPassword(string $password)
    {
        $this->_password = $password;
    }

    public function isAdmin(): bool
    {
        return $this->_admin;
    }

    public function setAdmin(bool $admin)
    {
        $this->_admin = $admin;
    }

    // Hydratation depuis tableau asso (résultat BDD)
    public function hydrate(array $data)
    {
        if (isset($data['usr_id'])) {
            $this->setId($data['usr_id']);
        }
        if (isset($data['usr_firstname'])) {
            $this->setFirstname($data['usr_firstname']);
        }
        if (isset($data['usr_lastname'])) {
            $this->setLastname($data['usr_lastname']);
        }
        if (isset($data['usr_email'])) {
            $this->setEmail($data['usr_email']);
        }
        if (isset($data['usr_password'])) {
            $this->setPassword($data['usr_password']);
        }
        if (isset($data['usr_admin'])) {
            $this->setAdmin((bool) $data['usr_admin']);
        }
    }
}
