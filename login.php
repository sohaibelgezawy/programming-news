<?php

require_once "inc/remember.php";
require_once "config/config.php";

restoreLogin();

// Redirect if already logged in
if (isset($_SESSION["role"])) {

    if ($_SESSION["role"] === "admin") {
        header("Location: admin/dashboard.php");
        exit;
    }

    if ($_SESSION["role"] === "user") {
        header("Location: index.php");
        exit;
    }
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Admin login
    if ($username === "admin" && $password === "Mo2026@1") {

        session_regenerate_id(true);

        $_SESSION["user_id"] = 0;
        $_SESSION["username"] = "admin";
        $_SESSION["role"] = "admin";

        header("Location: admin/dashboard.php");
        exit;
    }

    // User login
    $stmt = $pdo->prepare("
        SELECT * FROM users
        WHERE username = ? AND role = 'user'
        LIMIT 1
    ");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = "user";

        if (isset($_POST["remember"])) {
            rememberLogin($user["id"]);
        }

        header("Location: index.php");
        exit;

    } else {
        $error = "Username or password is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | Programming news</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="auth-card">
        <a class="brand" href="index.php"><b>The</b>Programming news</a>
        <p class="text-center text-muted mb-4">Log in to read and comment on the news.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Your username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Your password" required>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Keep me logged in</label>
            </div>
            <button type="submit" class="btn btn-news w-100 py-2">Log in</button>
        </form>

        <p class="text-center mt-4 mb-0 text-muted">
            New here? <a href="register.php" class="fw-bold text-danger text-decoration-none">Create an account</a>
        </p>
    </div>
</body>
</html>
