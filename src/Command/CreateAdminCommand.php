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
    name: 'app:create-admin',
    description: 'Create an admin user',
)]
class CreateAdminCommand extends Command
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

        // Check if admin user already exists
        $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'talelfaden@gmail.com']);

        if ($existingUser) {
            $io->warning('Admin user already exists!');
            return Command::SUCCESS;
        }

        // Create new admin user
        $admin = new User();
        $admin->setName('Admin User');
        $admin->setEmail('talelfaden@gmail.com');
        $admin->setRole('ROLE_ADMIN');

        // Hash the password
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'talelfaden');
        $admin->setPassword($hashedPassword);

        // Save to database
        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $io->success('Admin user created successfully!');
        $io->table(['Field', 'Value'], [
            ['Email', 'talelfaden@gmail.com'],
            ['Password', 'talelfaden'],
            ['Role', 'ROLE_ADMIN'],
        ]);

        return Command::SUCCESS;
    }
}
