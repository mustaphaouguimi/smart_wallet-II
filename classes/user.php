<?php
declare(strict_types=1);
class User{
    private int $id;
    private string $name;
    private string $email;
    private string $password;
    public function __construct(int $id,string $name,string $email,string $password ){
        $this->id=$id;
        $this->name=$name;
        $this->email=$email;
        $this->password=$password;
    }

    public function verifyPassword(string $saisi):bool{
        return password_verify($saisi,$this->password);
    }
}