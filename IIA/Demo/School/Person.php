<?php

namespace IIA\Demo\School;

class Person
{
    protected string $firstname;
    protected string $lastname;
    private ?\DateTime $birthdate = null;


    public function __construct(string $firstname, string $lastname)
    {
        $this->firstname = $firstname;
        $this->lastname = $lastname;
    }


    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): void
    {
        $this->firstname = $firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): void
    {
        $this->lastname = $lastname;
    }

    public function getBirthdate(): ?\DateTime
    {
        return $this->birthdate;
    }

    public function setBirthdate(?\DateTime $birthdate): void
    {
        $this->birthdate = $birthdate;
    }

    public function getFullName(): string
    {
        return $this->firstname . " " . $this->lastname;
    }

    public function getAge(): int
    {
        return $this->birthdate->diff(new \DateTime())->y;
    }

    public function showBirthdate(): void
    {
        if ($this->birthdate != null) {
            echo "Vous êtes né un " . $this->birthdate->format("l") . " le " . $this->birthdate->format("d/m/Y") . PHP_EOL;
        }
    }
}