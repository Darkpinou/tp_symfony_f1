<?php

namespace App\Repository;

use App\Entity\Infraction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

class InfractionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Infraction::class);
    }

    public function findByFilters(?int $teamId, ?int $driverId, ?\DateTimeImmutable $date): array
    {
        $queryBuilder = $this->createQueryBuilder('i')
            ->select('i, d, dt, t')
            ->leftJoin('i.driver', 'd')
            ->leftJoin('d.team', 'dt')
            ->leftJoin('i.team', 't')
            ->orderBy('i.occurredAt', 'DESC');

        if ($teamId !== null) {
            $queryBuilder->andWhere('t.id = :teamId OR dt.id = :teamId')->setParameter('teamId', $teamId);
        }
        if ($driverId !== null) {
            $queryBuilder->andWhere('d.id = :driverId')->setParameter('driverId', $driverId);
        }
        if ($date !== null) {
            $queryBuilder->andWhere('i.occurredAt = :date')->setParameter('date', $date, Types::DATE_IMMUTABLE);
        }

        return $queryBuilder->getQuery()->getResult();
    }
}
