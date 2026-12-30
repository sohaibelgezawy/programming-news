<?php

require_once "inc/remember.php";
require_once "config/config.php";

restoreLogin();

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
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($username === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Enter a valid username and email.";

    } elseif (strtolower($username) === "admin") {

        $error = "This username is reserved.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters.";

    } elseif ($password !== $confirm) {

        $error = "Passwords do not match.";

    } else {

        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);

        if ($check->fetch()) {

            $error = "That username or email is already registered.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, role)
                VALUES (?, ?, ?, 'user')
            ");
            $stmt->execute([$username, $email, $hashedPassword]);

            $newUserId = $pdo->lastInsertId();

            session_regenerate_id(true);

            $_SESSION["user_id"] = $newUserId;
            $_SESSION["username"] = $username;
            $_SESSION["role"] = "user";

            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign up | Programming news</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="auth-card">
        <a class="brand" href="index.php"><b>The</b>Programming news</a>
        <p class="text-center text-muted mb-4">Create an account to read and comment.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Choose a username" value="<?= htmlspecialchars($_POST["username"] ?? "") ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="At least 8 characters" minlength="8" required>
            </div>
            <div class="mb-4">
                <label class="form-label" for="confirm_password">Confirm password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Repeat the password" minlength="8" required>
            </div>
            <button type="submit" class="btn btn-news w-100 py-2">Create account</button>
        </form>

        <p class="text-center mt-4 mb-0 text-muted">
            Already registered? <a href="login.php" class="fw-bold text-danger text-decoration-none">Log in</a>
        </p>
    </div>
</body>
</html>
