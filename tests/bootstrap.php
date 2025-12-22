<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}

// Create test database schema
if (isset($_ENV['APP_ENV']) && $_ENV['APP_ENV'] === 'test') {
    $kernel = new \App\Kernel($_ENV['APP_ENV'], (bool) $_ENV['APP_DEBUG']);
    $kernel->boot();
    
    $application = new \Symfony\Bundle\FrameworkBundle\Console\Application($kernel);
    $application->setAutoExit(false);
    
    // Drop and create schema
    $input = new \Symfony\Component\Console\Input\ArrayInput([
        'command' => 'doctrine:schema:drop',
        '--force' => true,
        '--full-database' => true,
        '--env' => 'test',
    ]);
    $application->run($input, new \Symfony\Component\Console\Output\NullOutput());
    
    $input = new \Symfony\Component\Console\Input\ArrayInput([
        'command' => 'doctrine:schema:create',
        '--env' => 'test',
    ]);
    $application->run($input, new \Symfony\Component\Console\Output\NullOutput());
    
    $kernel->shutdown();
}
