<?php
namespace Cnrph\Shared\Dtos;

class UrgentisteDto 
{
    public function __construct(
        public readonly int $id,
        public readonly string $matricule,
        public readonly string $nom,
        public readonly string $prenom,
        public readonly ?string $email,
        public readonly float $tauxHoraire
    ) {}
}
