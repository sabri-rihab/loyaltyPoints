<?php
namespace App\Models\Repositories;
use App\Models\Entities\User;
use App\Models\Database;
use PDO;

class UserRepository 
{
    private $db;
    public function __construct()
    {
        $this->db = Database::getConnection();
    }    
    
    
    // --------------------------   Login   --------------------------
    public function Login($email, $password)
    {
        $stmt = $this->db->prepare("
        SELECT *
        FROM users
        WHERE email  = :email
        ");
        
        $stmt->execute([
            'email' => $email,
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }
        return new User(
            $user['_id'],
            $user['name'],
            $user['email'],
            "private",
            $user['total_points'],
            $user['createdat']
        );                    
    }

    //test : 
    // $repo = new UserRepository();
    // print_r($repo->Login('hajar@gmail.com', 'rihab20025'));


    // --------------------------   ADD User   --------------------------
        public function add(User $user)
        {
        $stmt = $this->db->prepare("    
        INSERT INTO `users`(`email`, `password`, `name`, `total_points`, `createdat`)
        VALUES (:email, :password, :name, :total_points, :createdat)
        ");
        
        
        $stmt->execute([
            ':name' => $user->getUsername(),
            ':email' => $user->getEmail(),
            ':password' => $user->getPassword(),
            ':total_points' => $user->getTotalPoints(),
            ':createdat' => $user->getCreated_at(),
        ]);    
        
        return true; 
        }    
        
        
        //test : 
        // $repo = new UserRepository();
        // $new_user = new Admin('nacer', 'nacer@gmail.com', 'nacer2025', 'Agadir', false, 'hello! i am Nacer, the new Admin');
        // $repo->add($new_user);


    public function updateLoyaltyPoints($userId, $points)
    {
        // Try to update using _id first (legacy/mongodb-style column?)
        // If that fails, it might be standard id. 
        // Based on Login method uses _id, we stick to it.
        $stmt = $this->db->prepare("UPDATE `users` SET `total_points` = :points WHERE `_id` = :id");
        return $stmt->execute([
            ':points' => $points,
            ':id' => $userId
        ]);    
    }

}