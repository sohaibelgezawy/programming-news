<?php
session_start();

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../config/config.php";

// Change comment status
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    $comment_id = (int)($_POST["comment_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    if (in_array($status, ["pending", "approved", "rejected"], true)) {
        $stmt = $pdo->prepare("UPDATE comments SET status = ? WHERE id = ?");
        $stmt->execute([$status, $comment_id]);
    }

    header("Location: comments.php");
    exit;
}

$pagetitle = "Comments";
$page = "comm";

$rows = $pdo->query("
    SELECT comments.*, posts.title AS post_title
    FROM comments
    LEFT JOIN posts ON comments.post_id = posts.id
    ORDER BY comments.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$badge = ["approved" => "success", "rejected" => "danger", "pending" => "warning text-dark"];

include("inc/header.php");
?>
<h1 class="h3 page-title mb-4"><i class="fa-solid fa-comments me-2"></i>Comments</h1>

<div class="card">
    <div class="card-header">All comments</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Author</th><th>Comment</th><th>Article</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php if ($rows): foreach ($rows as $row): $st = $row["status"]; ?>
                    <tr>
                        <td class="text-muted"><?= (int)$row["id"] ?></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($row["name"]) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($row["email"]) ?></small>
                        </td>
                        <td style="max-width:280px"><?= htmlspecialchars($row["comment"]) ?></td>
                        <td><?= htmlspecialchars($row["post_title"] ?? "Deleted article") ?></td>
                        <td><span class="badge bg-<?= $badge[$st] ?? $badge["pending"] ?>"><?= ucfirst(htmlspecialchars($st)) ?></span></td>
                        <td class="text-muted"><?= htmlspecialchars($row["created_at"]) ?></td>
                        <td class="text-end" style="min-width:230px">
                            <form method="POST" class="d-flex gap-1 justify-content-end mb-1">
                                <input type="hidden" name="comment_id" value="<?= (int)$row["id"] ?>">
                                <select name="status" class="form-select form-select-sm w-auto">
                                    <?php foreach (["pending", "approved", "rejected"] as $o): ?>
                                        <option value="<?= $o ?>" <?= $st === $o ? "selected" : "" ?>><?= ucfirst($o) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-dark">Save</button>
                            </form>
                            <a href="comment/edit.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="comment/delete.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this comment?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No comments yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include("inc/footer.php"); ?>
