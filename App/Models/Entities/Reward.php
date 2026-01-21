<?php
namespace App\Models\Entities;

class Reward
{
    private $id;
    private $name;
    private $points_required;
    private $description;
    private $stock;

    public function __construct($id, $name, $points_required, $description, $stock)
    {
        $this->id = $id;
        $this->name = $name;
        $this->points_required = $points_required;
        $this->description = $description;
        $this->stock = $stock;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getPointsRequired() { return $this->points_required; }
    public function getDescription() { return $this->description; }
    public function getStock() { return $this->stock; }
}