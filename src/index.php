<?php
require_once __DIR__ . '/../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader, [
    'cache' => __DIR__ . '/../cache/twig',
    'auto_reload' => true,
]);

// Simple case based router: Add your routes here
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Add cases for different routes and pass variables to the templates as needed
switch ($path) {
    case '/':
    case '/home':
        // Eg: passing a 'title' variable to the landing.twig template
        echo $twig->render('landing.twig', [
            'title' => 'Landing Page - Twig Starter Template',
        ]);
        break;

    case '/dashboard':
        echo $twig->render('dashboard.twig', [
            'title' => 'Dashboard - Twig Starter Template',
        ]);
        break;

    // Login route (GET shows form, POST can handle submission)
    case '/login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Basic placeholder for processing login data
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            // TODO: validate/authenticate user here

            echo $twig->render('login.twig', [
                'title' => 'Login - Twig Starter Template',
                'username' => $username,
                'message' => $username
                    ? 'Login attempted (implement auth logic).'
                    : null,
            ]);
        } else {
            echo $twig->render('login.twig', [
                'title' => 'Login - Twig Starter Template',
            ]);
        }
        break;

    // Signup route (GET shows form, POST can handle submission)
    case '/signup':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Basic placeholder for processing signup data
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            // TODO: validate/create user here

            echo $twig->render('signup.twig', [
                'title' => 'Sign Up - Twig Starter Template',
                'email' => $email,
                'message' => $email
                    ? 'Signup attempted (implement user creation).'
                    : null,
            ]);
        } else {
            echo $twig->render('signup.twig', [
                'title' => 'Sign Up - Twig Starter Template',
            ]);
        }
        break;

    default:
        echo $twig->render('404.twig', [
            'title' => '404 Not Found - Twig Starter Template',
        ]);
}
?>
