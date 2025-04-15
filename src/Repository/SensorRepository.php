<?php

namespace App\Repository;

use App\Entity\Sensor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SensorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sensor::class);
    }

    public function getRecentReadings(int $hours = 24): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.lastReading >= :date')
            ->setParameter('date', new \DateTime("-{$hours} hours"))
            ->orderBy('s.lastReading', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findLeakDetected(): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.threshold IS NOT NULL')
            ->andWhere('s.currentValue > s.threshold')
            ->andWhere('s.isActive = true')
            ->getQuery()
            ->getResult();
    }
}
