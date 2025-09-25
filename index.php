<?php
//inclure la clsse Cat
include "Cat.php";

//instancier l'objet la classe Cat
$monPremierChat = new Cat("Garfield");
//$monPremierChat->setName("Plume");
$monPremierChat->setAge(7);

echo "Mon premier chat, il s'appelle".$monPremierChat->getName().", agé de ".$monPremierChat->getAge();