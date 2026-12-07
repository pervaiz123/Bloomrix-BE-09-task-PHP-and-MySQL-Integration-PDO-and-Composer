<?php

declare(strict_types=1);

use BloomRix\BE09\Database\Database;
use BloomRix\BE09\Repositories\StudentRepository;
use BloomRix\BE09\Services\StudentService;
use Dotenv\Dotenv;

$projectRoot = dirname(__DIR__);

// Load Composer's PSR-4 autoloader.
require_once $projectRoot . '/vendor/autoload.php';

// Load local environment configuration.
Dotenv::createImmutable($projectRoot)->safeLoad();

// Load database configuration.
$databaseConfig = require $projectRoot . '/config/database.php';

// Create reusable database and student service instances.
$database = new Database($databaseConfig);

$studentRepository = new StudentRepository($database);

$studentService = new StudentService($studentRepository);

return [
    'database' => $database,
    'students' => $studentService,
];