<?php

namespace App\Repository;

use App\Entity\Quiz;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Quiz>
 *
 * @method Quiz|null find($id, $lockMode = null, $lockVersion = null)
 * @method Quiz|null findOneBy(array $criteria, array $orderBy = null)
 * @method Quiz[]    findAll()
 * @method Quiz[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class QuizRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Quiz::class);
    }

    public function findBySearch(string $search): array
    {
        return $this->createQueryBuilder('q')
            ->leftJoin('q.lesson', 'l')
            ->leftJoin('q.questions', 'qs')
            ->where('l.title LIKE :search OR l.subject LIKE :search OR qs.text LIKE :search')
            ->setParameter('search', '%' . $search . '%')
            ->orderBy('l.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByDifficultyRange(int $minDifficulty, int $maxDifficulty): array
    {
        return $this->createQueryBuilder('q')
            ->leftJoin('q.lesson', 'l')
            ->where('q.difficulty BETWEEN :min AND :max')
            ->setParameter('min', $minDifficulty)
            ->setParameter('max', $maxDifficulty)
            ->orderBy('q.difficulty', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findBySubject(string $subject): array
    {
        return $this->createQueryBuilder('q')
            ->leftJoin('q.lesson', 'l')
            ->where('l.subject = :subject')
            ->setParameter('subject', $subject)
            ->orderBy('l.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findWithQuestionCount(): array
    {
        return $this->createQueryBuilder('q')
            ->leftJoin('q.questions', 'qs')
            ->addSelect('COUNT(qs.id) as questionCount')
            ->groupBy('q.id')
            ->orderBy('questionCount', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
