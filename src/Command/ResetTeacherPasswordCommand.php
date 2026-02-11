<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:reset-teacher-password',
    description: 'Reset teacher password to a known value',
)]
class ResetTeacherPasswordCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        // No configuration needed
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $teacher = $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'alazmouri2@gmail.com']);

        if (!$teacher) {
            $io->error('Teacher user not found!');
            return Command::FAILURE;
        }

        // Reset password to 'teacher123'
        $hashedPassword = $this->passwordHasher->hashPassword($teacher, 'teacher123');
        $teacher->setPassword($hashedPassword);

        $this->entityManager->flush();

        $io->success('Teacher password reset successfully!');
        $io->table(['Field', 'Value'], [
            ['Email', 'alazmouri2@gmail.com'],
            ['New Password', 'teacher123'],
            ['Role', $teacher->getRole()],
        ]);

        return Command::SUCCESS;
    }
}
