<?php
if (!function_exists('initSession')) {
    function initSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}

if (!function_exists('makeSessionSecret')) {
    function makeSessionSecret(string $ip, string $agent)
    {
        $sessionHash = hash('sha512', $ip . "|" . $agent);
        $_SESSION['secret'] = $sessionHash;
    }
}

if (!function_exists('makeSessionId')) {
    function makeSessionId(int $id)
    {
        $_SESSION['id'] = $id;
    }
}

if (!function_exists('verifySession')) {
    function verifySession(string $ip, string $agent)
    {

        if (!isset($_SESSION['id']) || !isset($_SESSION['secret'])) {
            return false;
        }

        $securityHash = hash('sha512', $ip . "|" . $agent);
        if (!hash_equals($securityHash, $_SESSION['secret'])) {
            return false;
        }
        return true;
    }
}
