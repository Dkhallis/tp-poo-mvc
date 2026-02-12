<?php

require_once "autoload.php";

// Créer une classe pour gérer des chiens
// Avec des propriétés pour la race du chien et sa couleur
// Une méthode pour le faire aboyer
$medor = new Dog();
$medor->setName("Medor");
$medor->setBreed("Chihuahua");
$medor->setColor("Noir");
$medor->bark();
