<?php
declare(strict_types=1);

return [
    'displayErrorDetails'    => getenv('APP_DEBUG') === 'true', // set to false in production
    'addContentLengthHeader' => false, // Allow the web server to send the content-length header,
    // Database settings
    'database'               => [
        'driver'   => getenv('DATABASE_DRIVER'),
        'host'     => getenv('DATABASE_HOST'),
        'dbname'   => getenv('DATABASE_NAME'),
        'user'     => getenv('DATABASE_USER'),
        'password' => getenv('DATABASE_PASSWORD'),
        'port'     => getenv('DATABASE_PORT')
//        'charset'   => 'utf8',
//        'collation' => 'utf8_unicode_ci',
//        'prefix'    => '',
    ]
];
