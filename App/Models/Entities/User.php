<?php
namespace App\Models\Entities;
 class User 
{
    protected $_id;
    protected $username;
    protected $email;
    protected $password;
    protected $total_points;
    protected $created_at;


    public function __construct($_id, $username,$email, $password, $total_points = 0)
    {
        $this->_id = $_id;
        $this->username = $username;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);        
        $this->total_points = $total_points;
        $this->created_at = date('Y-m-d H:i:s');
    }


    public function getUserID(){ return $this->_id; }
    public function getUsername(){ return $this->username; }
    public function getEmail(){ return $this->email; }
    public function getPassword(){ return $this->password; }
    public function getTotalPoints(){ return $this->total_points; }
    public function getCreated_at(){ return $this->created_at; }
}