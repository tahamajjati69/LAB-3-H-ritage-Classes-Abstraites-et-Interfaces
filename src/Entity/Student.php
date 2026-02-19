<?php
declare(strict_types=1);

namespace App\Entity;

final class Student extends Personne
{
    private Filiere $filiere;

    public function __construct(?int $id, string $nom, string $email, Filiere $filiere)
    {
        parent::__construct($id, $nom, $email);
        $this->setFiliere($filiere);
    }

    public function getFiliere(): Filiere
    {
        return $this->filiere;
    }

    public function setFiliere(Filiere $filiere): void
    {
        $this->filiere = $filiere;
    }

    public function getRole(): string
    {
        return "Etudiant";
    }
}