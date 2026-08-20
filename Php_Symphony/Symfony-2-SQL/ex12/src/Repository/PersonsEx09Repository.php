<?php

namespace App\Repository;

use App\Entity\PersonsEx09;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PersonsEx09>
 */
class PersonsEx09Repository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PersonsEx09::class);
    }

    public function findAllWithRelations(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.bankAccountEx09', 'b')
            ->addSelect('b')
            ->leftJoin('p.addresses', 'a')
            ->addSelect('a')
            ->getQuery()
            ->getResult();
    }

    public function findBySortedByName(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.bankAccountEx09', 'b')
            ->addSelect('b')
            ->leftJoin('p.addresses', 'a')
            ->addSelect('a')
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByBirthdateWithRelations(string $birthdate): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.bankAccountEx09', 'b')
            ->addSelect('b')
            ->leftJoin('p.addresses', 'a')
            ->addSelect('a')
            ->where('p.birthdate = :birthdate')
            ->setParameter('birthdate', new \DateTime($birthdate))
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return PersonsEx09[] Returns an array of PersonsEx09 objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PersonsEx09
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
