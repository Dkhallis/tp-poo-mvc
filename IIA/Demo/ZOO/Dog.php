<?php
namespace IIA\Demo\ZOO;


abstract class Dog
{
    private string $name;
    private string $breed;
    private string $color;

    abstract public function makeNoise(): void;

    const string BREED_BULLDOG ="Bulldog";
    const string BREED_BEAGLE = "Beagle";

    public function getBreed(): string
    {
        return $this->breed;
    }

    public function setBreed(string $breed): void
    {
        $this->breed = $breed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }


    public function bark(): void
    {
        echo"ouaf ouaf" . PHP_EOL;

    }

}
