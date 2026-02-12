<?php

require __DIR__.'/vendor/autoload.php';

use App\Kernel;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArgvInput;
use Symfony\Component\Dotenv\Dotenv;
use App\Entity\User;

$dotenv = new Dotenv();
$dotenv->load(__DIR__.'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();

$container = $kernel->getContainer();
$entityManager = $container->get('doctrine.orm.entity_manager');
$passwordHasher = $container->get('security.user_password_hasher');

$userRepository = $entityManager->getRepository(User::class);
$user = $userRepository->findOneBy(['email' => 'talelfaden@gmail.com']);

if ($user) {
    $hashedPassword = $passwordHasher->hashPassword($user, 'talelfaden');
    $user->setPassword($hashedPassword);
    $user->setRole('ROLE_ADMIN');
    $entityManager->flush();
    echo "User talelfaden@gmail.com updated with hashed password and ROLE_ADMIN.\n";
} else {
    echo "User talelfaden@gmail.com not found.\n";
}
