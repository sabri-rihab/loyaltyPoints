<?php

class Point_Transaction
{
    private int $_id;
    private int $user_id;
    private int $type;
    private int $amount;
    private int $description;
    private int $balance_after;
    private int $created_at;

    public function __construc($_id, $user_id, $type, $amount, $description, $balance_after, $created_at){
        $this->_id = $_id;
        $this->user_id = $user_id;
        $this->type = $type;
        $this->amount = $amount;
        $this->description = $description;
        $this->balance_after = $balance_after;
        $this->created_at = $created_at;
    }

    public function getID(){ return $this->_id;}
    public function getuserID(){ return $this->user_id;}
    public function getType(){ return $this->type;}
    public function getAmount(){ return $this->amount;}
    public function getDescription(){ return $this->description;}
    public function getBalancAfter(){ return $this->balance_after;}
    public function getCreateAt(){ return $this->created_at;}


}