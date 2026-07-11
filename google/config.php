<?php

require_once __DIR__ . '/../vendor/autoload.php';

$client = new Google_Client();

$client->setApplicationName('Vitalis Medical Clinic');

$file = __DIR__ . '/../credentials/google-credentials.json';

$client->setAuthConfig($file);

$client->setScopes([
    Google_Service_Calendar::CALENDAR
]);

$client->setAccessType('offline');

$client->setPrompt('consent');

$client->setRedirectUri('http://localhost:8080/Clinic-1.0.0/google/callback.php');



define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'ifeadigod69@gmail.com');
define('SMTP_PASSWORD', 'npfl rvya zgcu xhfs');
define('SMTP_PORT', 587);