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
    name: 'app:reset-student-password',
    description: 'Reset student password to a known value',
)]
class ResetStudentPasswordCommand extends Command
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

        $student = $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'alazmouri1@gmail.com']);

        if (!$student) {
            $io->error('Student user not found!');
            return Command::FAILURE;
        }

        // Reset password to 'student123'
        $hashedPassword = $this->passwordHasher->hashPassword($student, 'student123');
        $student->setPassword($hashedPassword);

        $this->entityManager->flush();

        $io->success('Student password reset successfully!');
        $io->table(['Field', 'Value'], [
            ['Email', 'alazmouri1@gmail.com'],
            ['New Password', 'student123'],
            ['Role', $student->getRole()],
        ]);

        return Command::SUCCESS;
    }
}
