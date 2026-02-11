<?php

namespace App\Repository;

use App\Entity\StudentAnswer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StudentAnswer>
 *
 * @method StudentAnswer|null find($id, $lockMode = null, $lockVersion = null)
 * @method StudentAnswer|null findOneBy(array $criteria, array $orderBy = null)
 * @method StudentAnswer[]    findAll()
 * @method StudentAnswer[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class StudentAnswerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StudentAnswer::class);
    }

    public function save(StudentAnswer $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(StudentAnswer $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Find all answers for a specific student
     */
    public function findByStudent($student): array
    {
        return $this->createQueryBuilder('sa')
            ->where('sa.student = :student')
            ->setParameter('student', $student)
            ->orderBy('sa.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all answers for a specific quiz
     */
    public function findByQuiz($quiz): array
    {
        return $this->createQueryBuilder('sa')
            ->join('sa.question', 'q')
            ->where('q.quiz = :quiz')
            ->setParameter('quiz', $quiz)
            ->orderBy('sa.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find answers for a specific student in a specific quiz
     */
    public function findByStudentAndQuiz($student, $quiz): array
    {
        return $this->createQueryBuilder('sa')
            ->join('sa.question', 'q')
            ->where('sa.student = :student')
            ->andWhere('q.quiz = :quiz')
            ->setParameter('student', $student)
            ->setParameter('quiz', $quiz)
            ->orderBy('sa.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Calculate score for a student in a quiz
     */
    public function calculateScore($student, $quiz): int
    {
        return $this->createQueryBuilder('sa')
            ->select('COUNT(sa.id)')
            ->join('sa.question', 'q')
            ->where('sa.student = :student')
            ->andWhere('q.quiz = :quiz')
            ->andWhere('sa.isCorrect = true')
            ->setParameter('student', $student)
            ->setParameter('quiz', $quiz)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Get total questions in a quiz
     */
    public function getTotalQuestions($quiz): int
    {
        return $this->createQueryBuilder('sa')
            ->select('COUNT(DISTINCT sa.id)')
            ->join('sa.question', 'q')
            ->where('q.quiz = :quiz')
            ->setParameter('quiz', $quiz)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
