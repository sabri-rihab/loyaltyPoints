<?php
namespace App\Models\Repositories;

use App\Models\Database;
use App\Models\Entities\PointsTransaction;
use PDO;

class PointsTransactionRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create($userId, $type, $amount, $description, $balanceAfter)
    {
        $sql = "INSERT INTO points_transactions (user_id, type, amount, description, balance_after, createdat) 
                VALUES (:user_id, :type, :amount, :description, :balance_after, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId,
            ':type' => $type,
            ':amount' => $amount,
            ':description' => $description,
            ':balance_after' => $balanceAfter
        ]);
        
        return $this->db->lastInsertId();
    }

    public function findAllByUserId($userId)
    {
        $sql = "SELECT * FROM points_transactions WHERE user_id = :user_id ORDER BY createdat DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $transactions = [];
        
        foreach ($results as $row) {
            $transactions[] = new PointsTransaction(
                $row['id'],
                $row['user_id'],
                $row['type'],
                $row['amount'],
                $row['description'],
                $row['balance_after'],
                $row['createdat']
            );
        }
        
        return $transactions;
    }
}
