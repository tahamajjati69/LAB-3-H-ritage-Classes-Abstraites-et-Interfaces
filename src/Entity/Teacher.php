<?php
declare(strict_types=1);

namespace App\Entity;

final class Teacher extends Personne
{
    private string $grade;

    public function __construct(?int $id, string $nom, string $email, string $grade)
    {
        parent::__construct($id, $nom, $email);
        $this->setGrade($grade);
    }

    public function getGrade(): string
    {
        return $this->grade;
    }

    public function setGrade(string $grade): void
    {
        $grade = trim($grade);
        if ($grade === '') {
            throw new \InvalidArgumentException("Le grade est obligatoire.");
        }
        $this->grade = $grade;
    }

    public function getRole(): string
    {
        return "Enseignant";
    }
}