<?php

// Generate a CSRF token and store it in the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Function to verify submitted CSRF token
function verifyCSRFToken($token) {

    if (
        empty($token) ||
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        return false;
    }

    return true;
}