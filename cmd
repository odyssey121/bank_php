#!/usr/bin/env php
<?php


require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Console\Application;

$application = new Application();

$commands = require __DIR__ . '/src/Command/bootstrap.php';
$application->addCommands($commands);

$application->run();
