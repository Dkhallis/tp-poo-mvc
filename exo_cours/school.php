<?php
require_once "autoload.php";

/** @var Person[] $personnes */
$personnes = [];

$john = new Person("John","Doe");
$john->setBirthdate(new DateTime());
$personnes[] = $john;
echo $john->getFullName() . PHP_EOL;

$jane = new Student("Jane", "Doe");
echo $jane->getFullName() . PHP_EOL;
$personnes[] = $jane;

// $john->showBirthdate();

$pierre = new Teacher("Pierre","Jehan");
$pierre->setBirthdate(new DateTime());
$pierre->addSubject(Subject::CSS);
$pierre->addSubject(Subject::HTML);
$personnes[] = $pierre;

// $pierre->showBirthdate();

foreach ($personnes as $personne) {
    $personne->showBirthdate();
}
/*
$nb_personnes = count($personnes);
for ($i = 0; $i < $nb_personnes; $i++) {
    $personne = $personnes[$i];
    $personne->showBirthdate();
}

$i = 0;
while ($i < $nb_personnes) {
    $personne = $personnes[$i];
    $personne->showBirthdate()
    $i++;
}
*/