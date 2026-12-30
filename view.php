<?php
require_once "inc/remember.php";
require_once "config/config.php";

restoreLogin();

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare("
    SELECT posts.*, categories.name AS category_name
    FROM posts
    LEFT JOIN categories ON posts.category_id = categories.id
    WHERE posts.id = ?
");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found");
}

// Add Comment
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_comment"])) {

    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "user") {
        header("Location: login.php");
        exit;
    }

    $user_id = $_SESSION["user_id"];
    $comment = trim($_POST["comment"] ?? "");

    if ($comment !== "") {

        $stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $insert = $pdo->prepare("
                INSERT INTO comments (post_id, user_id, name, email, comment, status)
                VALUES (?, ?, ?, ?, ?, 'pending')
            ");
            $insert->execute([$id, $user_id, $user["username"], $user["email"], $comment]);

            header("Location: view.php?id=" . $id . "&success=1");
            exit;
        }
    }

    header("Location: view.php?id=" . $id . "&error=1");
    exit;
}

// Approved comments only
$s = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE post_id = ? AND status = 'approved'");
$s->execute([$id]);
$count = (int)$s->fetchColumn();

$p = $pdo->prepare("
    SELECT * FROM comments
    WHERE post_id = ? AND status = 'approved'
    ORDER BY created_at DESC
");
$p->execute([$id]);
$comments = $p->fetchAll(PDO::FETCH_ASSOC);

// Sidebar: latest other stories
$l = $pdo->prepare("
    SELECT posts.id, posts.title, posts.image, posts.created_at, categories.name AS category_name
    FROM posts LEFT JOIN categories ON posts.category_id = categories.id
    WHERE posts.id <> ?
    ORDER BY posts.created_at DESC LIMIT 5
");
$l->execute([$id]);
$latest = $l->fetchAll(PDO::FETCH_ASSOC);

$pagetitle = $post["title"];
$page = "view";
$loggedIn = isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "user";

include("inc/header.php");
?>
<main class="container py-4">
    <div class="row g-5">

        <!-- Article -->
        <article class="col-lg-8">
            <a href="index.php" class="text-decoration-none meta"><i class="fa-solid fa-arrow-left me-1"></i> Back to latest news</a>

            <div class="mt-3 mb-2">
                <span class="cat-tag"><?= htmlspecialchars($post["category_name"] ?? "General") ?></span>
            </div>
            <h1 class="display-5 mb-3"><?= htmlspecialchars($post["title"]) ?></h1>
            <p class="meta mb-4">
                <i class="fa-regular fa-clock me-1"></i>
                Published <?= date("F j, Y \a\\t g:i A", strtotime($post["created_at"])) ?>
            </p>

            <img src="admin/uploads/<?= htmlspecialchars($post["image"]) ?>" alt="" class="img-fluid rounded w-100 mb-4" style="max-height:520px;object-fit:cover">

            <div class="article-body">
                <?= nl2br(htmlspecialchars($post["content"])) ?>
            </div>

            <!-- Comments -->
            <section class="mt-5 pt-4 border-top" id="comments">
                <h2 class="section-title">Comments <span class="meta fw-normal">(<?= $count ?>)</span></h2>

                <?php if (isset($_GET["success"])): ?>
                    <div class="alert alert-success">Thanks. Your comment is waiting for admin approval.</div>
                <?php endif; ?>
                <?php if (isset($_GET["error"])): ?>
                    <div class="alert alert-danger">Write a comment before you send it.</div>
                <?php endif; ?>

                <?php if ($comments): foreach ($comments as $row): ?>
                    <div class="d-flex gap-3 mb-4">
                        <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center flex-none fw-bold" style="width:44px;height:44px;flex:none">
                            <?= htmlspecialchars(strtoupper(mb_substr($row["name"], 0, 1))) ?>
                        </div>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($row["name"]) ?>
                                <span class="meta fw-normal ms-2"><?= htmlspecialchars($row["created_at"]) ?></span>
                            </div>
                            <p class="mb-0"><?= nl2br(htmlspecialchars($row["comment"])) ?></p>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-muted">No comments yet. Start the conversation.</p>
                <?php endif; ?>

                <div class="panel mt-4">
                    <h3 class="h5 mb-3">Leave a comment</h3>
                    <?php if ($loggedIn): ?>
                        <p class="meta">Commenting as <strong><?= htmlspecialchars($_SESSION["username"]) ?></strong></p>
                        <form method="POST">
                            <textarea name="comment" class="form-control mb-3" rows="4" placeholder="Write your comment..." required></textarea>
                            <button type="submit" name="add_comment" class="btn btn-news">Post comment</button>
                        </form>
                    <?php else: ?>
                        <p class="mb-0">
                            <a href="login.php" class="fw-bold">Log in</a> to join the conversation.
                        </p>
                    <?php endif; ?>
                </div>
            </section>
        </article>

        <!-- Sidebar -->
        <aside class="col-lg-4">
            <div style="position:sticky;top:90px">
                <h2 class="section-title">More news</h2>
                <?php foreach ($latest as $row): ?>
                    <a class="side-item" href="view.php?id=<?= (int)$row["id"] ?>">
                        <img src="admin/uploads/<?= htmlspecialchars($row["image"]) ?>" alt="">
                        <div>
                            <h4><?= htmlspecialchars($row["title"]) ?></h4>
                            <span class="meta"><?= htmlspecialchars($row["category_name"] ?? "General") ?> · <?= date("M j", strtotime($row["created_at"])) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</main>
<?php include("inc/footer.php"); ?>
