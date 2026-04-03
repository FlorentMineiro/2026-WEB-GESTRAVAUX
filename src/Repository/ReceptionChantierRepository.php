<?php

namespace App\Repository;

use App\Entity\ReceptionChantier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ReceptionChantierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ReceptionChantier::class);
    }

    public function findByChantier($chantier)
    {
        return $this->createQueryBuilder('r')
            ->where('r.chantier = :chantier')
            ->setParameter('chantier', $chantier)
            ->orderBy('r.dateReception', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
