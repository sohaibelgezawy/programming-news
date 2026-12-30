<?php
session_start();

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../config/config.php";

$categ  = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$error  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name   = trim($_POST["name"] ?? "");
    $desc   = trim($_POST["desc"] ?? "");
    $cat_id = (int)($_POST["category_id"] ?? 0);

    $img = "";
    if (!empty($_FILES["img"]["name"])) {
        // Keep the original name, but only allow real image types
        $ext = strtolower(pathinfo($_FILES["img"]["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"], true)) {
            $error = "Upload a JPG, PNG, GIF or WEBP image.";
        } else {
            $img = uniqid() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES["img"]["name"]));
            move_uploaded_file($_FILES["img"]["tmp_name"], "uploads/" . $img);
        }
    }

    if ($error === "") {
        $stmt = $pdo->prepare("INSERT INTO posts(title, content, image, category_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $img, $cat_id]);
        header("Location: posts.php");
        exit;
    }
}

$pagetitle = "Articles";
$page = "post";

$rows = $pdo->query("
    SELECT posts.*, categories.name AS category_name
    FROM posts
    LEFT JOIN categories ON posts.category_id = categories.id
    ORDER BY posts.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

include("inc/header.php");
?>
<h1 class="h3 page-title mb-4"><i class="fa-solid fa-newspaper me-2"></i>Articles</h1>

<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card mb-4">
    <div class="card-header">Publish an article</div>
    <div class="card-body">
        <form class="row g-3" method="post" enctype="multipart/form-data">
            <div class="col-md-6">
                <label for="name" class="form-label">Headline</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="col-md-3">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <option value="">Select category</option>
                    <?php foreach ($categ as $c): ?>
                        <option value="<?= (int)$c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="img" class="form-label">Image</label>
                <input type="file" name="img" class="form-control" id="img" accept="image/*">
            </div>
            <div class="col-12">
                <label for="desc" class="form-label">Article text</label>
                <textarea class="form-control" id="desc" name="desc" rows="6" required></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-dark" name="add"><i class="fa-solid fa-plus me-1"></i> Publish</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">All articles</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Image</th><th>Headline</th><th>Category</th><th>Published</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php if ($rows): foreach ($rows as $row): ?>
                    <tr>
                        <td class="text-muted"><?= (int)$row["id"] ?></td>
                        <td><img class="thumb" src="uploads/<?= htmlspecialchars($row["image"]) ?>" alt=""></td>
                        <td style="max-width:360px">
                            <div class="fw-bold"><?= htmlspecialchars($row["title"]) ?></div>
                            <small class="text-muted"><?= htmlspecialchars(mb_strimwidth($row["content"], 0, 90, "…", "UTF-8")) ?></small>
                        </td>
                        <td><span class="badge text-bg-danger"><?= htmlspecialchars($row["category_name"] ?? "None") ?></span></td>
                        <td class="text-muted"><?= htmlspecialchars($row["created_at"]) ?></td>
                        <td class="text-end">
                            <a href="posts/inc/edit.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="posts/inc/delete.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this article?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No articles yet. Publish the first one above.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include("inc/footer.php"); ?>
