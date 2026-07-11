<?php

session_start();

require 'config.php';

if (!isset($_GET['code'])) {
    exit("Authorization failed.");
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    exit($token['error']);
}

file_put_contents(
    __DIR__ . '/token.json',
    json_encode($token)
);

echo "Google successfully connected!";