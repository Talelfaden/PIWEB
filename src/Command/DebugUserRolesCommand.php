<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:debug-user-roles',
    description: 'Debug user roles and redirection logic',
)]
class DebugUserRolesCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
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

        $users = $this->entityManager->getRepository(User::class)->findAll();

        $tableData = [];
        foreach ($users as $user) {
            $primaryRole = $user->getRole();
            $allRoles = $user->getRoles();
            
            // Simulate the redirection logic
            $redirectRoute = 'app_login'; // default
            if ($primaryRole === 'ROLE_ADMIN') {
                $redirectRoute = 'admin_dashboard';
            } elseif ($primaryRole === 'ROLE_TEACHER') {
                $redirectRoute = 'app_teacher_dashboard';
            } elseif ($primaryRole === 'ROLE_STUDENT') {
                $redirectRoute = 'app_student_dashboard';
            }

            $tableData[] = [
                $user->getId(),
                $user->getEmail(),
                $primaryRole,
                implode(', ', $allRoles),
                $redirectRoute
            ];
        }

        $io->table(['ID', 'Email', 'Primary Role', 'All Roles', 'Should Redirect To'], $tableData);

        return Command::SUCCESS;
    }
}
