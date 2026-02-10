<?php
/*
 Entité Movement - représente un mouvement de stock
*/

namespace StockOFolie\Entities;

class Movement
{

    // Attributs
    private ?int $_id = null;
    private int $_quantity = 0;
    private string $_type = '';
    private ?string $_date = null;
    private ?int $_prdId = null;
    private ?int $_usrId = null;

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

    public function getQuantity(): int
    {
        return $this->_quantity;
    }

    public function setQuantity(int $quantity)
    {
        $this->_quantity = $quantity;
    }

    public function getType(): string
    {
        return $this->_type;
    }

    public function setType(string $type)
    {
        $this->_type = $type;
    }

    public function getDate(): ?string
    {
        return $this->_date;
    }

    public function setDate(string $date)
    {
        $this->_date = $date;
    }

    public function getPrdId(): ?int
    {
        return $this->_prdId;
    }

    public function setPrdId(int $prdId)
    {
        $this->_prdId = $prdId;
    }

    public function getUsrId(): ?int
    {
        return $this->_usrId;
    }

    public function setUsrId(int $usrId)
    {
        $this->_usrId = $usrId;
    }

    // Hydratation depuis tableau asso (résultat BDD)
    public function hydrate(array $data)
    {
        if (isset($data['mvt_id'])) {
            $this->setId($data['mvt_id']);
        }
        if (isset($data['mvt_quantity'])) {
            $this->setQuantity($data['mvt_quantity']);
        }
        if (isset($data['mvt_type'])) {
            $this->setType($data['mvt_type']);
        }
        if (isset($data['mvt_date'])) {
            $this->setDate($data['mvt_date']);
        }
        if (isset($data['prd_id'])) {
            $this->setPrdId($data['prd_id']);
        }
        if (isset($data['usr_id'])) {
            $this->setUsrId($data['usr_id']);
        }
    }
}
