<?php
session_start();

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../config/config.php";

$pagetitle = "Dashboard";
$page = "home";

$stats = [
    ["Articles",          "fa-newspaper",   $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn()],
    ["Categories",        "fa-layer-group", $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn()],
    ["Pending comments",  "fa-comments",    $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn()],
    ["Registered users",  "fa-users",       $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()],
];

include("inc/header.php");
?>
<h1 class="h3 page-title mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
    <?php foreach ($stats as [$label, $icon, $value]): ?>
        <div class="col-6 col-xl-3">
            <div class="card p-3 stat">
                <div class="ico"><i class="fa-solid <?= $icon ?>"></i></div>
                <div>
                    <div class="num"><?= (int)$value ?></div>
                    <small class="text-muted"><?= $label ?></small>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include("users.php"); ?>
<?php include("inc/footer.php"); ?>
