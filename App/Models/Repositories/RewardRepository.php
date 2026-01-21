<?php
namespace App\Models\Repositories;

use App\Models\Database;
use App\Models\Entities\Reward;
use PDO;

class RewardRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM rewards WHERE stock != 0"); // Show unlimited (-1) or positive stock
        $stmt->execute();
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $rewards = [];
        
        foreach ($results as $row) {
            $rewards[] = new Reward(
                $row['id'],
                $row['name'],
                $row['points_required'],
                $row['description'],
                $row['stock']
            );
        }
        
        return $rewards;
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM rewards WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Reward(
                $row['id'],
                $row['name'],
                $row['points_required'],
                $row['description'],
                $row['stock']
            );
        }
        
        return null;
    }

    public function decrementStock($id)
    {
        // Don't decrement if stock is -1 (unlimited)
        $stmt = $this->db->prepare("UPDATE rewards SET stock = stock - 1 WHERE id = :id AND stock > 0");
        return $stmt->execute([':id' => $id]);
    }
}
