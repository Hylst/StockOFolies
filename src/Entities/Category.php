<?php
/*
 Entité Category - représente une catégorie de produits
 Peut avoir une catégorie parente (hiérarchie)
*/

namespace StockOFolie\Entities;

class Category
{

    // Attributs
    private ?int $_id = null;
    private string $_name = '';
    private ?int $_parent_id = null;

    // Constructeur vide (hydratation manuelle après)
    public function __construct()
    {
    }

    // getters + setters

    public function getId(): ?int
    {
        return $this->_id;
    }

    public function setId(int $id)
    {
        $this->_id = $id;
    }

    public function getName(): string
    {
        return $this->_name;
    }

    public function setName(string $name)
    {
        $this->_name = trim($name);  // trim espaces
    }

    public function getParentId(): ?int
    {
        return $this->_parent_id;
    }

    public function setParentId(?int $parentId)
    {
        $this->_parent_id = $parentId;
    }

    // pou hydrater l'objet depuis un tableau asso (résultat BDD)
    public function hydrate(array $data)
    {
        if (isset($data['ctg_id'])) {
            $this->setId($data['ctg_id']);
        }
        if (isset($data['ctg_name'])) {
            $this->setName($data['ctg_name']);
        }
        if (isset($data['ctg_parent_id'])) {
            $this->setParentId($data['ctg_parent_id']);
        }
    }
}
