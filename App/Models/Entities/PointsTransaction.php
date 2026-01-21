<?php
namespace App\Models\Entities;

class PointsTransaction
{
    private $id;
    private $user_id;
    private $type;
    private $amount;
    private $description;
    private $balance_after;
    private $created_at;

    public function __construct($id, $user_id, $type, $amount, $description, $balance_after, $created_at)
    {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->type = $type;
        $this->amount = $amount;
        $this->description = $description;
        $this->balance_after = $balance_after;
        $this->created_at = $created_at;
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getType() { return $this->type; }
    public function getAmount() { return $this->amount; }
    public function getDescription() { return $this->description; }
    public function getBalanceAfter() { return $this->balance_after; }
    public function getCreatedAt() { return $this->created_at; }
}
