#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Config\EnvValidator;
use Dotenv\Dotenv;
use Hyperf\Contract\ApplicationInterface;
use Hyperf\Di\ClassLoader;
use Psr\Container\ContainerInterface;
use Symfony\Component\Console\Application;

! defined('BASE_PATH') && define('BASE_PATH', dirname(__DIR__, 1));

require BASE_PATH . '/vendor/autoload.php';

if (file_exists(BASE_PATH . '/.env')) {
    Dotenv::createImmutable(BASE_PATH)->safeLoad();
}

EnvValidator::validate();

ClassLoader::init();

/** @var ContainerInterface $container */
$container = require BASE_PATH . '/config/container.php';

/** @var Application $application */
$application = $container->get(ApplicationInterface::class);
$application->run();
