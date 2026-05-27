<?php

session_set_cookie_params([
    "lifetime" => 1800,
    "domain" => "",
    "path" => "/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax",
]);

session_start();

if (!isset($_SESSION["last_regeneration"])) {
    session_regenerate_id(true);
    $_SESSION["last_regeneration"] = time();
} else {
    $interval = 60 * 30;

    if (time() - $interval >= $_SESSION["last_regeneration"]) {
        session_regenerate_id(true);
        $_SESSION["last_regeneration"] = time();
    }
}