
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/config.php";

// Create remember token
function rememberLogin($userId) {

    global $pdo;

    $selector = bin2hex(random_bytes(12));
    $token = bin2hex(random_bytes(32));

    $tokenHash = hash("sha256", $token);

    $expires = date(
        "Y-m-d H:i:s",
        time() + (30 * 86400)
    );

    $stmt = $pdo->prepare("
        INSERT INTO remember_tokens
        (user_id, selector, token_hash, expires_at)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $userId,
        $selector,
        $tokenHash,
        $expires
    ]);

    setcookie(
        "remember_me",
        $selector . ":" . $token,
        [
            "expires" => time() + (30 * 86400),
            "path" => "/phpblog/",
            "httponly" => true,
            "secure" => false,
            "samesite" => "Lax"
        ]
    );
}


// Restore user login
function restoreLogin() {

    global $pdo;

    if (isset($_SESSION["user_id"])) {
        return;
    }

    if (empty($_COOKIE["remember_me"])) {
        return;
    }

    $parts = explode(":", $_COOKIE["remember_me"]);

    if (count($parts) !== 2) {
        forgetLogin();
        return;
    }

    [$selector, $token] = $parts;

    if (
        !ctype_xdigit($selector) ||
        !ctype_xdigit($token)
    ) {
        forgetLogin();
        return;
    }

    $stmt = $pdo->prepare("
        SELECT *
        FROM remember_tokens
        WHERE selector = ?
        AND expires_at > NOW()
    ");

    $stmt->execute([$selector]);

    $saved = $stmt->fetch();

    if (!$saved) {
        forgetLogin();
        return;
    }

    if (!hash_equals(
        $saved["token_hash"],
        hash("sha256", $token)
    )) {
        forgetLogin();
        return;
    }

    $stmt = $pdo->prepare("
        SELECT id, username, role
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$saved["user_id"]]);

    $user = $stmt->fetch();

    if (!$user || $user["role"] !== "user") {
        forgetLogin();
        return;
    }

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"] = $user["role"];

    // Rotate the token after successful restoration
    $stmt = $pdo->prepare("
        DELETE FROM remember_tokens WHERE id = ?
    ");

    $stmt->execute([$saved["id"]]);

    rememberLogin($user["id"]);
}


// Remove remembered login
function forgetLogin() {

    global $pdo;

    if (!empty($_COOKIE["remember_me"])) {

        $parts = explode(":", $_COOKIE["remember_me"]);

        if (
            count($parts) === 2 &&
            ctype_xdigit($parts[0])
        ) {

            $stmt = $pdo->prepare("
                DELETE FROM remember_tokens
                WHERE selector = ?
            ");

            $stmt->execute([$parts[0]]);
        }
    }

    setcookie(
        "remember_me",
        "",
        [
            "expires" => time() - 3600,
            "path" => "/phpblog/",
            "httponly" => true,
            "secure" => false,
            "samesite" => "Lax"
        ]
    );
}
