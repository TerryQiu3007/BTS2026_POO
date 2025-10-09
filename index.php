<?php

//include 
require __DIR__ . '/vendor/autoload.php';

use  poo\spa\Cat;
use  poo\spa\Dog;

//instancier l'objet la classe Cat
$monPremierChat = new Cat("Garfield");
//$monPremierChat->setName("Plume");
$monPremierChat->setAge(7);


$monPremierChien=new Dog("Médore");
$monPremierChien->setAge(5);

echo "Mon premier chat, il s'appelle".$monPremierChat->getName().", agé de ".$monPremierChat->getAge();
echo "Mon premier chien, il s'appelle".$monPremierChien->getName().", agé de ".$monPremierChien->getAge();