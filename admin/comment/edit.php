<?php
$pagetitle = "Comments";
$page = "comm";
include("../inc/header.php");
include("../../config/config.php");
$post = $pdo->query("SELECT * FROM posts")->fetchAll(PDO::FETCH_ASSOC);
$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT * FROM comments WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    header("Location: ../comments.php");
}
if (isset($_POST["update"])) {

    $name = trim($_POST['name']);
    $desc = trim($_POST['desc']);
    $post_id = $_POST['post_id'];

    $stmt = $pdo->prepare(
        'UPDATE comments SET `post_id`=?,`name`=?,`comment`=?  WHERE id = ?'
    );
    $stmt->execute([$post_id,$name, $desc,$id ]);
    header('Location: ../comments.php');
    exit();
}

?>

<div class="container  pt-3 " style="width: 1750px; padding-left: 60px;">
    <h3><i class="fa-solid fa-layer-group"></i> Comments Management</h3>
    <hr class="w-100">

    <div class="card1 mb-4">
        <div class="card">
            <div class="card-header">
                Edit
            </div>
            <div class="card-body">
                <form class="row" method="post" enctype="multipart/form-data">
                    <div class=" col-2">
                        <label for="1" class="form-label">Your name</label>
                        <input type="text" class="form-control" id="1" name="name" value="<?= htmlspecialchars($row["name"]) ?>" required>
                    </div>
                    <div class=" col-3">
                        <label for="2" class="form-label">Comment</label>
                        <input type="text" class="form-control" id="2" name="desc" value="<?= htmlspecialchars($row["comment"]) ?>" required>
                    </div>
                    <div class="col-2">
                        <label class="form-label">Select Post</label>

                        <select name="post_id" class="form-select" required>

                            <option value="">Select Post</option>

                            <?php foreach ($post as $c) { ?>

                                <option value="<?= $c['id'] ?>" <?= ($row['post_id'] == $c['id']) ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($c['title']) ?>

                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <button type="submit" name="update" class="btn btn-outline-success col-1"
                        style="height: 40px; margin-top: 31px;">

                        <i class="fa-solid fa-rotate"></i>
                        Update

                    </button>
                </form>
            </div>
        </div>
    </div>
</div>