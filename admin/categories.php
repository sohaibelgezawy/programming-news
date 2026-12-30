<?php
session_start();

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $desc = trim($_POST["desc"] ?? "");

    if ($name !== "") {
        $stmt = $pdo->prepare("INSERT INTO categories(name, `description`) VALUES (?, ?)");
        $stmt->execute([$name, $desc]);
    }

    header("Location: categories.php");
    exit;
}

$pagetitle = "Categories";
$page = "cat";

$rows = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include("inc/header.php");
?>
<h1 class="h3 page-title mb-4"><i class="fa-solid fa-layer-group me-2"></i>Categories</h1>

<div class="card mb-4">
    <div class="card-header">Add a category</div>
    <div class="card-body">
        <form class="row g-3 align-items-end" method="post">
            <div class="col-md-4">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="col-md-6">
                <label for="desc" class="form-label">Description</label>
                <input type="text" class="form-control" id="desc" name="desc" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100" name="add"><i class="fa-solid fa-plus me-1"></i> Add</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">All categories</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Name</th><th>Description</th><th>Created</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php if ($rows): foreach ($rows as $row): ?>
                    <tr>
                        <td class="text-muted"><?= (int)$row["id"] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($row["name"]) ?></td>
                        <td><?= htmlspecialchars($row["description"]) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($row["created_at"]) ?></td>
                        <td class="text-end">
                            <a href="categories/edit.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="categories/delete.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this category?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No categories yet. Add the first one above.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include("inc/footer.php"); ?>
