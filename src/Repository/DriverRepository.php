<?php

namespace App\Repository;

use App\Entity\Driver;
use App\Enum\DriverRole;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class DriverRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Driver::class);
    }

    public function findStarters(): array
    {
        return $this->createQueryBuilder('d')
            ->select('d, t')
            ->innerJoin('d.team', 't')
            ->andWhere('d.role = :role')
            ->setParameter('role', DriverRole::Starter)
            ->orderBy('t.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
