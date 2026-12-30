
<?php

require_once "inc/remember.php";

if (
    isset($_SESSION["role"]) &&
    $_SESSION["role"] === "admin"
) {
    // Admin does not use Remember Me
} else {
    forgetLogin();
}

$_SESSION = [];

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        [
            "expires" => time() - 42000,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => "Lax"
        ]
    );
}

session_destroy();

header("Location: login.php");
exit;
