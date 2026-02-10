<?php
/*
 Entité Product - représente un produit
 Un produit peut appartenir à plusieurs catégories (relation N:N)
*/

namespace StockOFolie\Entities;

class Product
{

    // Attributs
    private ?int $_id = null;
    private string $_ean_code = '';
    private string $_designation = '';
    private int $_quantity = 0;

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

    public function getEanCode(): string
    {
        return $this->_ean_code;
    }

    public function setEanCode(string $eanCode)
    {
        $this->_ean_code = trim($eanCode);
    }

    public function getDesignation(): string
    {
        return $this->_designation;
    }

    public function setDesignation(string $designation)
    {
        $this->_designation = trim($designation);
    }

    public function getQuantity(): int
    {
        return $this->_quantity;
    }

    public function setQuantity(int $quantity)
    {
        $this->_quantity = $quantity;
    }

    // Hydratation depuis tableau asso (résultat BDD)
    public function hydrate(array $data)
    {
        if (isset($data['prd_id'])) {
            $this->setId($data['prd_id']);
        }
        if (isset($data['prd_ean_code'])) {
            $this->setEanCode($data['prd_ean_code']);
        }
        if (isset($data['prd_designation'])) {
            $this->setDesignation($data['prd_designation']);
        }
        if (isset($data['prd_quantity'])) {
            $this->setQuantity($data['prd_quantity']);
        }
    }
}
