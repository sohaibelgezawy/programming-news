<?php
include("../../../config/config.php");
include("../../inc/header.php");
$categ = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header("Location: ../posts.php");
    exit();
}

if (isset($_POST["update"])) {

    $name = trim($_POST['name']);
    $desc = trim($_POST['desc']);
    $cat_id = $_POST['category_id'];
    $img = $row['image'];

    if (!empty($_FILES['img']['name'])) {

        $img = time() . "_" . basename($_FILES['img']['name']);
        $tmp = $_FILES['img']['tmp_name'];

        $target = '../../uploads/' . $img;

        if (move_uploaded_file($tmp, $target)) {

            if (!empty($row['image'])) {
                $old = '../../uploads/' . $row['image'];

                // if (file_exists($old)) {
                //     unlink($old);
                // }
            }
        }
    }

    $stmt = $pdo->prepare(
        "UPDATE posts SET title = ?, content = ?, image = ?, category_id = ? WHERE id = ?"
    );

    $stmt->execute([$name, $desc, $img, $cat_id, $id]);

    header("Location: ../../posts.php");
    exit();
}
?>

<div class="container pt-3" style="width: 1750px; padding-left: 60px;">

    <h3>
        <i class="fa-solid fa-layer-group"></i>
        Posts Management
    </h3>

    <hr class="w-100">

    <div class="card1 mb-4">
        <div class="card">

            <div class="card-header">
                Edit Post
            </div>

            <div class="card-body">

                <form class="row" method="post" enctype="multipart/form-data">

                    <div class="col-2">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="name"
                            value="<?= htmlspecialchars($row['title']) ?>" required>
                    </div>

                    <div class="col-3">
                        <label class="form-label">Content</label>
                        <input type="text" class="form-control" name="desc"
                            value="<?= htmlspecialchars($row['content']) ?>" required>
                    </div>

                    <div class="col-2">
                        <label class="form-label">Choose Image</label>

                        <input type="file" name="img" class="form-control">


                    </div>

                    <div class="col-2">
                        <label class="form-label">Select Category</label>

                        <select name="category_id" class="form-select" required>

                            <option value="">Select Category</option>

                            <?php foreach ($categ as $c) { ?>

                                <option value="<?= $c['id'] ?>" <?= ($row['category_id'] == $c['id']) ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($c['name']) ?>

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