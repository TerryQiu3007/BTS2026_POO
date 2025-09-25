<?php

class Cat {
    private string $name;
    private int $age;
    private string $color;

    /**
     * param Name Nom du chat
     */

    public function __construct(string $name)
    {
        $this->name=$name;
    }

    public function setName(string $name): void
    {
        $this->name=$name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setAge(int $age): void
    {
        $this->age=$age;
    }

    public function getAge(): int
    {
        return $this->age;
    
    }
}
?>