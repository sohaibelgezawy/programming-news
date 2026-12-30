<?php
$pagetitle = "Contact";
$page = "contact";

$sent = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === "") {
        $error = "Fill in your name, a valid email and a message.";
    } else {
        // Add mail() or a database insert here if you want to store messages.
        $sent = true;
    }
}

include("inc/header.php");
?>
<main class="container py-5">
    <div class="row g-5">
        <div class="col-lg-5">
            <h1 class="display-6 mb-3">Contact the newsroom</h1>
            <p class="text-muted mb-4">Have a tip, a correction or a question? Send us a message and we will get back to you.</p>
            <ul class="list-unstyled">
                <li class="mb-3"><i class="fa-solid fa-envelope text-danger me-2"></i> elfqy6884@gmail.com</li>
                <li class="mb-3"><i class="fa-solid fa-phone text-danger me-2"></i> +20 1022 98 6490</li>
                <li class="mb-3"><i class="fa-solid fa-location-dot text-danger me-2"></i> Elbehera, Egypt</li>
            </ul>
        </div>
        <div class="col-lg-7">
            <div class="panel">
                <?php if ($sent): ?>
                    <div class="alert alert-success mb-0">Message sent. Thanks for writing to us.</div>
                <?php else: ?>
                    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-news px-4">Send message</button>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php include("inc/footer.php"); ?>
