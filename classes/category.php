<?php
declare(strict_types=1);

class Category{
    private int $id;
    private string $name;
    private string $description;

    public function __construct(int $id,string $name,string $description){
        $this->id=$id;
        $this->name=$name;
        $this->description=$description;
    }
}