<?php

namespace App\Repository;

use App\Entity\AvancementChantier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class AvancementChantierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AvancementChantier::class);
    }

    public function findLatestByChantier($chantier)
    {
        return $this->createQueryBuilder('a')
            ->where('a.chantier = :chantier')
            ->setParameter('chantier', $chantier)
            ->orderBy('a.dateMiseAJour', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
