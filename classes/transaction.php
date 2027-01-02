<?php
declare(strict_types=1);
abstract class transaction{
    public function __construct(
        protected  int $id,
        protected float $amount,
        protected string $description,
        protected string $transaction_date

    ){}
    public function getid():int{
        return $this->id;
    }

    public function getamount():float{
        return $this->amount;
    }
    public function getdate():string{
        return $this->transaction_date;
    }

    public function setamount(float $amount):bool{
        if($amount<=0){
            return false;
        }
        $this->amount=$amount;
        return true;
    }
    abstract public function getSignedAmount():float;
}