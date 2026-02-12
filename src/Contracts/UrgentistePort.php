<?php
namespace Cnrph\Shared\Contracts;

interface UrgentistePort 
{
    public function findById(int $id): ?\Cnrph\Shared\Dtos\UrgentisteDto;
    public function findByMatricule(string $matricule): ?\Cnrph\Shared\Dtos\UrgentisteDto;
    public function findAllActifs(): array;
    public function getGardesPourPeriode(int $urgentisteId, string $debut, string $fin): array;
    public function estActif(int $id): bool;
}
