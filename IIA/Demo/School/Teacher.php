<?php

namespace IIA\Demo\School;


class Teacher extends Person
{
    /** @var Subject[] $subjects */
    private array $subjects;

    /**
     * Retourne la liste des sujets de l'enseignant
     * @return Subject[] La liste des sujets
     */
    public function getSubjects(): array
    {
        return $this->subjects;
    }
    /**
     *Définir la liste des sujets de l'enseignant
     *@param Subject[] $subjects
     */

    public function setSubjects(array $subjects): void
    {
        $this->subjects = $subjects;
    }

     /**
     * Ajouter un sujet dans la liste des sujets de l'enseignant.
     *@param Subject $subject Le sujet à ajouter
     */
    public function addSubject(Subject $subject): void
    {
        $this->subjects[] = $subject;
    }
}