<?php

class Cat extends Animal{

    /**
     * param Name Nom du chat
     */

    public function __construct(string $name)
    {
        parent::__construct($name);
    }
  
    
}
?>