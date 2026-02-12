<?php

namespace App\Repository;

use App\Entity\Lesson;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Lesson>
 */
class LessonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Lesson::class);
    }

    /**
     * Find all lessons with their performance report for a specific student
     */
    public function findWithUserProgress(int $studentId): array
    {
        return $this->createQueryBuilder('l')
            ->select('l as lesson', 'pr.masteryStatus', 'pr.quizScore')
            ->leftJoin('l.performanceReports', 'pr', 'WITH', 'pr.student = :studentId')
            ->setParameter('studentId', $studentId)
            ->getQuery()
            ->getResult();
    }

    /**
     * Find lessons that are In Progress (Have report but not MASTERED)
     */
    public function findInProgress(int $studentId): array
    {
        return $this->createQueryBuilder('l')
            ->select('l as lesson', 'pr.masteryStatus', 'pr.quizScore')
            ->innerJoin('l.performanceReports', 'pr')
            ->where('pr.student = :studentId')
            ->andWhere('pr.masteryStatus != :status')
            ->setParameter('studentId', $studentId)
            ->setParameter('status', 'MASTERED')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find lessons that are Mastered
     */
    public function findMastered(int $studentId): array
    {
        return $this->createQueryBuilder('l')
            ->select('l as lesson', 'pr.masteryStatus', 'pr.quizScore')
            ->innerJoin('l.performanceReports', 'pr')
            ->where('pr.student = :studentId')
            ->andWhere('pr.masteryStatus = :status')
            ->setParameter('studentId', $studentId)
            ->setParameter('status', 'MASTERED')
            ->getQuery()
            ->getResult();
    }
    /**
     * Search and Sort lessons with user progress
     */
    public function searchAndSort(int $studentId, ?string $query = null, ?string $subject = null, ?string $sortBy = 'createdAt', ?string $sortOrder = 'DESC'): array
    {
        $qb = $this->createQueryBuilder('l')
            ->select('l as lesson', 'pr.masteryStatus', 'pr.quizScore')
            ->leftJoin('l.performanceReports', 'pr', 'WITH', 'pr.student = :studentId')
            ->setParameter('studentId', $studentId);

        if ($query) {
            $qb->andWhere('l.title LIKE :query OR l.subject LIKE :query')
               ->setParameter('query', '%' . $query . '%');
        }

        if ($subject) {
            $qb->andWhere('l.subject = :subject')
               ->setParameter('subject', $subject);
        }

        // Validate sort field
        $allowedSortFields = ['title', 'subject', 'difficulty', 'id'];
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'id';
        }

        $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';
        $qb->orderBy('l.' . $sortBy, $sortOrder);

        return $qb->getQuery()->getResult();
    }
}
