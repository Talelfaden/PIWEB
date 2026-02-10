<?php

namespace App\Entity;

use App\Repository\PerformanceReportRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PerformanceReportRepository::class)]
#[ORM\Table(name: 'performance_report')]
class PerformanceReport
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: StudentProfile::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull]
    private ?StudentProfile $student = null;

    #[ORM\ManyToOne(inversedBy: 'performanceReports', targetEntity: Lesson::class)]
    #[ORM\JoinColumn(name: 'lesson_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull]
    private ?Lesson $lesson = null;

    #[ORM\Column(name: 'quiz_score', nullable: true)]
    private ?float $quizScore = null;

    #[ORM\Column(name: 'weak_topics', type: Types::TEXT, nullable: true)]
    private ?string $weakTopics = null;

    #[ORM\Column(name: 'mastery_status', length: 50, nullable: true)]
    #[Assert\Length(max: 50)]
    private ?string $masteryStatus = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStudent(): ?StudentProfile
    {
        return $this->student;
    }

    public function setStudent(?StudentProfile $student): static
    {
        $this->student = $student;

        return $this;
    }

    public function getLesson(): ?Lesson
    {
        return $this->lesson;
    }

    public function setLesson(?Lesson $lesson): static
    {
        $this->lesson = $lesson;

        return $this;
    }

    public function getQuizScore(): ?float
    {
        return $this->quizScore;
    }

    public function setQuizScore(?float $quizScore): static
    {
        $this->quizScore = $quizScore;

        return $this;
    }

    public function getWeakTopics(): ?string
    {
        return $this->weakTopics;
    }

    public function setWeakTopics(?string $weakTopics): static
    {
        $this->weakTopics = $weakTopics;

        return $this;
    }

    public function getMasteryStatus(): ?string
    {
        return $this->masteryStatus;
    }

    public function setMasteryStatus(?string $masteryStatus): static
    {
        $this->masteryStatus = $masteryStatus;

        return $this;
    }
}

