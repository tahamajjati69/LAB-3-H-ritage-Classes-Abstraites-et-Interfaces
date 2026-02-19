<?php
declare(strict_types=1);

namespace App\Entity;

final class Filiere
{
    private int $id;
    private string $nom;

    public function __construct(int $id, string $nom)
    {
        $this->id = $id;
        $this->nom = $nom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }
}
