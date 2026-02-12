<?php

namespace App\Entity;

use App\Repository\TeacherProfileRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TeacherProfileRepository::class)]
#[ORM\Table(name: 'teacher_profile')]
class TeacherProfile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'teacherProfile', targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull]
    private ?User $user = null;

    #[ORM\Column(name: 'created_at', type: 'datetime')]
    #[Assert\NotNull]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\OneToMany(mappedBy: 'teacher', targetEntity: Group::class)]
    private Collection $groups;

    #[ORM\OneToMany(mappedBy: 'teacher', targetEntity: TeacherComment::class)]
    private Collection $comments;

    public function __construct()
    {
        $this->groups = new ArrayCollection();
        $this->comments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, Group>
     */
    public function getGroups(): Collection
    {
        return $this->groups;
    }

    public function addGroup(Group $group): static
    {
        if (!$this->groups->contains($group)) {
            $this->groups->add($group);
            $group->setTeacher($this);
        }

        return $this;
    }

    public function removeGroup(Group $group): static
    {
        if ($this->groups->removeElement($group)) {
            if ($group->getTeacher() === $this) {
                $group->setTeacher(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, TeacherComment>
     */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    public function addComment(TeacherComment $comment): static
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setTeacher($this);
        }

        return $this;
    }

    public function removeComment(TeacherComment $comment): static
    {
        if ($this->comments->removeElement($comment)) {
            if ($comment->getTeacher() === $this) {
                $comment->setTeacher(null);
            }
        }

        return $this;
    }
}

