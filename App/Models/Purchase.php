<?php
namespace App\Models;
use PDO; 
use App\Models\Database;

class Purchase
{
    private $db;
    // private $table = 'purchases';
    
    public function __construct()
    {
        $this->db = Database::getConnection();
    }
    
    // Méthode existante
    public function create($data)
    {
        $sql = "INSERT INTO purchases (user_id, total_amount, status, created_at) 
                VALUES (:user_id, :total_amount, :status, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':total_amount' => $data['total_amount'],
            ':status' => $data['status']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    // Méthode existante
    public function getUserPurchases($userId)
    {
        $sql = "SELECT * FROM purchases  
                WHERE user_id = :user_id 
                ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // TODO: Ajouter d'autres méthodes selon les besoins
}