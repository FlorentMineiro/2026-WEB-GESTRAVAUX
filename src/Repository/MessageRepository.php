<?php

namespace App\Repository;

use App\Entity\Message;
use App\Entity\Utilisateur;
use App\Entity\Chantier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Message>
 */
class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    /**
     * Récupère la conversation entre deux utilisateurs sur un chantier donné.
     */
    public function findConversation(Utilisateur $user1, Utilisateur $user2, Chantier $chantier): array
    {
        return $this->createQueryBuilder('m')
            ->where('m.chantier = :chantier')
            ->andWhere(
                '(m.expediteur = :u1 AND m.destinataire = :u2) OR (m.expediteur = :u2 AND m.destinataire = :u1)'
            )
            ->setParameter('chantier', $chantier)
            ->setParameter('u1', $user1)
            ->setParameter('u2', $user2)
            ->orderBy('m.dateEnvoi', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte les messages non lus pour un utilisateur.
     */
    public function countUnread(Utilisateur $user): int
    {
        return (int) $this->createQueryBuilder('m')
            ->select('COUNT(m.id_message)')
            ->where('m.destinataire = :user')
            ->andWhere('m.estLu = false')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Liste des conversations (dernier message par chantier+interlocuteur).
     */
    public function findConversationsForUser(Utilisateur $user): array
    {
        return $this->createQueryBuilder('m')
            ->where('m.expediteur = :user OR m.destinataire = :user')
            ->setParameter('user', $user)
            ->orderBy('m.dateEnvoi', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
