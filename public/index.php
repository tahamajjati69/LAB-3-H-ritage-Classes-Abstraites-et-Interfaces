<?php
declare(strict_types=1);


use App\Entity\Filiere;
use App\Entity\Etudiant;
use App\Entity\Enseignant;
use App\Entity\Student;
use App\Entity\Teacher;
use App\Service\PrinterService;

$fInfo = new Filiere(1, "Info");

$e1 = new Student(null, "hiba", "hiba@example.com", $fInfo);
$e2 = new Student(null, "taha", "taha@example.com", $fInfo);

$ens1 = new Teacher(null, "Dr ahmed", "ahmed@example.com", "Maitre de conferences");

$personnes = [$e1, $e2, $ens1];

$printer = new PrinterService();
$printer->printLabels($personnes);

echo PHP_EOL . "Export tableau (exemple) :" . PHP_EOL;
print_r($e1->toArray());
print_r($ens1->toArray());