<?php

namespace App\Repository;

use App\Entity\PerformanceReport;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PerformanceReport>
 */
class PerformanceReportRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PerformanceReport::class);
    }

    // Add custom repository methods here if needed
}
