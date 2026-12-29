<?php

namespace App\Repository;

use App\Entity\Emprunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    public function retards(): array
    {
        // Le test strict exclut les prêts à rendre aujourd’hui. Un retour enregistré exclut aussi le prêt.
        return $this->createQueryBuilder('e')
            ->andWhere('e.dateRetour IS NULL AND e.dateRetourPrevue < :jour')
            ->setParameter('jour', new \DateTimeImmutable('today'))
            ->orderBy('e.dateRetourPrevue', 'ASC')->getQuery()->getResult();
    }
}
