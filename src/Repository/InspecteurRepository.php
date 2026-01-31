<?php

namespace App\Repository;

use App\Entity\Inspecteur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository pour l'entité Inspecteur.
 * 
 * Permet d'effectuer des requêtes personnalisées sur la table inspecteur.
 * Utilisé notamment pour trouver un inspecteur par son email (lien avec la table utilisateur).
 * 
 * @extends ServiceEntityRepository<Inspecteur>
 */
class InspecteurRepository extends ServiceEntityRepository
{
    /**
     * Constructeur du repository.
     * 
     * Initialise le repository avec l'entité Inspecteur.
     * 
     * @param ManagerRegistry $registry Le gestionnaire de registre Doctrine
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Inspecteur::class);
    }

    //    /**
    //     * @return Inspecteur[] Returns an array of Inspecteur objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Inspecteur
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
