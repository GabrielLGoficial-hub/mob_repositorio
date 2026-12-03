<?php
require_once __DIR__ . "/../config/sessionManage.php";

initSession();
echo session_status() . "\n";

makeSessionId(1);
makeSessionSecret($_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']);

echo print_r($_SESSION);
echo "\n";

echo verifySession($_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']);
