<?php
require_once __DIR__ . '/../../vendor/autoload.php';

$fb = new \Facebook\Facebook([
  'app_id' => '821527076920811',
  'app_secret' => 'b9b0a26721de2f5ac4a4e5f5d2111693',
  'default_graph_version' => 'v19.0',
]);

$fb_helper = $fb->getRedirectLoginHelper();
$redirectURL = 'http://localhost/WebCatToc/router.php?controller=auth&action=facebookCallback';
$permissions = ['email'];
$facebookLoginUrl = $fb_helper->getLoginUrl($redirectURL, $permissions);
