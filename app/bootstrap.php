<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

// Start session for authentication
session_start();

Flight::register('db', 'PDO', array(
    'sqlite:' . DB_PATH,
    null,
    null,
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    )
));

Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';
