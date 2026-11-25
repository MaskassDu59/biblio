<?php

namespace App\Repository;

use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    //    /**
    //     * @return Livre[] Returns an array of Livre objects
    //     */

    public function findRecents(int $anneeMin): array
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.annee >= :anneeMin')
            ->setParameter('anneeMin', $anneeMin)
            ->orderBy('l.annee', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findAllAvecAuteur(): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.auteur', 'a')
            ->addSelect('a')
            ->orderBy('l.titre', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function rechercher(string $q): array
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.titre LIKE :q')
            ->setParameter('q', "%$q%")
            ->leftJoin('l.auteur', 'a')
            ->addSelect('a')
            ->orderBy('l.titre', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}
