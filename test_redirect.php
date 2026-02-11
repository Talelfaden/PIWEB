<?php

require_once __DIR__ . '/vendor/autoload_runtime.php';

use App\Kernel;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

$kernel = new Kernel('dev', true);
$kernel->boot();

$container = $kernel->getContainer();
$entityManager = $container->get('doctrine.orm.entity_manager');

echo "=== Testing User Redirection Logic ===\n\n";

$users = $entityManager->getRepository(User::class)->findAll();

foreach ($users as $user) {
    echo "User: " . $user->getEmail() . "\n";
    echo "Primary Role: " . $user->getRole() . "\n";
    echo "All Roles: " . implode(', ', $user->getRoles()) . "\n";
    
    // Simulate SecurityController logic
    $role = $user->getRole();
    $redirectRoute = 'app_login'; // default
    
    if ($role === 'ROLE_ADMIN') {
        $redirectRoute = 'admin_dashboard';
    } elseif ($role === 'ROLE_TEACHER') {
        $redirectRoute = 'app_teacher_dashboard';
    } elseif ($role === 'ROLE_STUDENT') {
        $redirectRoute = 'app_student_dashboard';
    }
    
    echo "Should redirect to: " . $redirectRoute . "\n";
    
    // Test if user can access their dashboard
    $hasCorrectRole = false;
    if ($role === 'ROLE_ADMIN' && in_array('ROLE_ADMIN', $user->getRoles())) {
        $hasCorrectRole = true;
    } elseif ($role === 'ROLE_TEACHER' && in_array('ROLE_TEACHER', $user->getRoles())) {
        $hasCorrectRole = true;
    } elseif ($role === 'ROLE_STUDENT' && in_array('ROLE_STUDENT', $user->getRoles())) {
        $hasCorrectRole = true;
    }
    
    echo "Has correct role access: " . ($hasCorrectRole ? 'YES' : 'NO') . "\n";
    echo str_repeat("-", 50) . "\n";
}

echo "=== Route Verification ===\n";

try {
    $router = $container->get('router');
    $routes = ['admin_dashboard', 'app_teacher_dashboard', 'app_student_dashboard'];
    
    foreach ($routes as $routeName) {
        try {
            $route = $router->getRouteCollection()->get($routeName);
            if ($route) {
                echo "Route '$routeName': " . $route->getPath() . " - OK\n";
            } else {
                echo "Route '$routeName': NOT FOUND\n";
            }
        } catch (Exception $e) {
            echo "Route '$routeName': NOT FOUND - " . $e->getMessage() . "\n";
        }
    }
} catch (Exception $e) {
    echo "Error getting router: " . $e->getMessage() . "\n";
}
