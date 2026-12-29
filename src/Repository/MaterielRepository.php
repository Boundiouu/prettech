<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    public function chercher(int $categorie, string $etat, string $mot): array
    {
        $qb = $this->createQueryBuilder('m')->join('m.categorie', 'c')->addSelect('c')
            ->leftJoin('m.emprunts', 'e')->addSelect('e')->orderBy('m.nom', 'ASC');
        if ($categorie) {
            $qb->andWhere('c.id = :cat')->setParameter('cat', $categorie);
        }
        if ($etat !== '') {
            $qb->andWhere('m.etat = :etat')->setParameter('etat', $etat);
        }
        if ($mot !== '') {
            $qb->andWhere('m.nom LIKE :mot OR m.reference LIKE :mot OR m.description LIKE :mot')
                ->setParameter('mot', "%$mot%");
        }

        return $qb->getQuery()->getResult();
    }
}
