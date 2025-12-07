<?php
require_once __DIR__ . '/../../vendor/autoload.php';

$googleClient = new Google\Client();
$googleClient->setClientId('220334722595-rhm2jplt7ksei37dqntto8slhm71m74v.apps.googleusercontent.com');
$googleClient->setClientSecret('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');
$googleClient->setRedirectUri('http://localhost/WebCatToc/router.php?controller=auth&action=googleCallback');
$googleClient->addScope('email');
$googleClient->addScope('profile');

$googleClient->setPrompt('select_account'); 
