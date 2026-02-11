<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpKernel\Kernel;

// Bootstrap the Symfony application
$kernel = new Kernel('dev', true);
$kernel->boot();

$container = $kernel->getContainer();

// Get the entity manager and password hasher
$entityManager = $container->get('doctrine.orm.entity_manager');
$passwordHasher = $container->get('security.password_hasher');

// Check if admin user already exists
$existingUser = $entityManager->getRepository(User::class)->findOneBy(['email' => 'talelfaden@gmail.com']);

if ($existingUser) {
    echo "Admin user already exists!\n";
    exit(0);
}

// Create new admin user
$admin = new User();
$admin->setName('Admin User');
$admin->setEmail('talelfaden@gmail.com');
$admin->setRole('ROLE_ADMIN');

// Hash the password
$hashedPassword = $passwordHasher->hashPassword($admin, 'talelfaden');
$admin->setPassword($hashedPassword);

// Save to database
$entityManager->persist($admin);
$entityManager->flush();

echo "Admin user created successfully!\n";
echo "Email: talelfaden@gmail.com\n";
echo "Password: talelfaden\n";
