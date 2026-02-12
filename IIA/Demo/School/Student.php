<?php

namespace IIA\Demo\School;

class Student extends Person
{
    /** @var int[] $notes  */
    private array  $notes;

    public function getNotes(): array
    {
        return $this->notes;
    }

    public function setNotes(array $notes): void
    {
        $this->notes = $notes;
    }

    public function addNote(int $note): void
    {
        $this->notes[] = $note;
    }
    public function getAverage(): float
    {

//        $total = 0;
//        $nb_notes = count($this->notes);
//        for ($i = 0; $i < $nb_notes; $i++) {
//            $total = $total + $this->notes[$i];
//        }
//        $total = 0;
//    foreach ($this->notes as $note){
//        $total += $note;
//    }
//
//      return $total / $nb_notes;
        return array_sum ($this->notes) / count($this->notes);
    }

    public function getFullName(): string
    {
        return "Etudiant : " . $this->firstname . " " . $this->lastname;
    }
}