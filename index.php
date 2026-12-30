
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
require_once "inc/remember.php";
require_once "config/config.php";

restoreLogin();

// Logged-in users can see the news feed (admin too, for "View site" in the dashboard)
if (!isset($_SESSION["user_id"]) || !in_array($_SESSION["role"] ?? "", ["user", "admin"], true)) {
    header("Location: login.php");
    exit;
}

$pagetitle = "Latest news";
$page = "home";

function excerpt(string $text, int $len = 120): string
{
    return mb_strimwidth(strip_tags($text), 0, $len, "…", "UTF-8");
}

// Optional category filter: index.php?cat=3
$catId = (int)($_GET["cat"] ?? 0);

$sql = "SELECT posts.*, categories.name AS category_name
        FROM posts
        LEFT JOIN categories ON posts.category_id = categories.id";
$params = [];
if ($catId > 0) {
    $sql .= " WHERE posts.category_id = ?";
    $params[] = $catId;
}
$sql .= " ORDER BY posts.created_at DESC, posts.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$lead   = $posts[0] ?? null;
$side   = array_slice($posts, 1, 4);
$others = array_slice($posts, 5);

include("inc/header.php");
?>
<main class="container py-4">

    <!-- Category filter -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="index.php" class="chip <?= $catId === 0 ? 'active' : '' ?>">All stories</a>
        <?php foreach ($cats as $c): ?>
            <a href="index.php?cat=<?= (int)$c["id"] ?>" class="chip <?= $catId === (int)$c["id"] ? 'active' : '' ?>">
                <?= htmlspecialchars($c["name"]) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!$lead): ?>
        <div class="panel text-center py-5">
            <h2 class="h4">No stories here yet</h2>
            <p class="text-muted mb-3">Nothing has been published in this section. Check back soon.</p>
            <a href="index.php" class="btn btn-ink">See all stories</a>
        </div>
    <?php else: ?>

        <!-- Lead story + latest list -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <a class="hero" href="view.php?id=<?= (int)$lead["id"] ?>">
                    <img src="admin/uploads/<?= htmlspecialchars($lead["image"]) ?>" alt="">
                    <div class="hero-text">
                        <span class="cat-tag"><?= htmlspecialchars($lead["category_name"] ?? "General") ?></span>
                        <h2 class="headline mt-2 mb-2"><?= htmlspecialchars($lead["title"]) ?></h2>
                        <p class="mb-2 d-none d-md-block" style="max-width:60ch"><?= htmlspecialchars(excerpt($lead["content"], 170)) ?></p>
                        <small><?= date("M j, Y", strtotime($lead["created_at"])) ?></small>
                    </div>
                </a>
            </div>
            <div class="col-lg-4">
                <h2 class="section-title">Just in</h2>
                <?php foreach ($side as $row): ?>
                    <a class="side-item" href="view.php?id=<?= (int)$row["id"] ?>">
                        <img src="admin/uploads/<?= htmlspecialchars($row["image"]) ?>" alt="">
                        <div>
                            <h4><?= htmlspecialchars($row["title"]) ?></h4>
                            <span class="meta"><?= htmlspecialchars($row["category_name"] ?? "General") ?> · <?= date("M j", strtotime($row["created_at"])) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
                <?php if (!$side): ?><p class="text-muted">More stories are on the way.</p><?php endif; ?>
            </div>
        </div>

        <!-- More stories -->
        <?php if ($others): ?>
            <h2 class="section-title">More stories</h2>
            <div class="row g-4">
                <?php foreach ($others as $row): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <a class="story" href="view.php?id=<?= (int)$row["id"] ?>">
                            <img src="admin/uploads/<?= htmlspecialchars($row["image"]) ?>" alt="">
                            <div class="mt-2">
                                <span class="cat-tag"><?= htmlspecialchars($row["category_name"] ?? "General") ?></span>
                                <h3><?= htmlspecialchars($row["title"]) ?></h3>
                                <p><?= htmlspecialchars(excerpt($row["content"])) ?></p>
                                <span class="meta"><?= date("M j, Y", strtotime($row["created_at"])) ?></span>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</main>
<?php include("inc/footer.php"); ?>
