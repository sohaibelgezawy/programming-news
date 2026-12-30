<?php
// Partial: included by dashboard.php ($pdo comes from config.php).
$users = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        Registered users
        <span class="badge text-bg-dark"><?= count($users) ?></span>
    </div>
    <div class="table-responsive" style="max-height:480px">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light" style="position:sticky;top:0">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users): foreach ($users as $user): ?>
                    <tr>
                        <td class="text-muted"><?= (int)$user["id"] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($user["username"]) ?></td>
                        <td><?= htmlspecialchars($user["email"]) ?></td>
                        <td class="text-muted"><?= date("M j, Y", strtotime($user["created_at"])) ?></td>
                        <td class="text-end">
                            <form action="delete_user.php" method="POST" onsubmit="return confirm('Delete this user?')">
                                <input type="hidden" name="id" value="<?= (int)$user["id"] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No registered users yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
