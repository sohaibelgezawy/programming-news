<?php
$pagetitle = "Categories ";
$page = "cat";
include("../inc/header.php");
include("../../config/config.php");
$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    header("Location: ../categories.php");
}
if (isset($_POST["update"])) {

    $name = trim($_POST['name']);
    $desc = trim($_POST['desc']);

    $stmt = $pdo->prepare(
        'UPDATE categories SET name = ? ,`description` = ?  WHERE id = ?'
    );
    $stmt->execute([$name, $desc, $id]);
    header('Location: ../categories.php');
    exit();
}

?>
<div class="container  pt-3 " style="width: 1750px; padding-left: 60px;">
    <h3><i class="fa-solid fa-layer-group"></i> Categories Management</h3>
    <hr class="w-100">

    <div class="card1 mb-4">
        <div class="card">
            <div class="card-header">
                Edit Category
            </div>
            <div class="card-body">
                <form class="row" method="post" enctype="multipart/form-data">
                    <div class=" col-4">
                        <label for="1" class="form-label">Catagory Name</label>
                        <input type="text" class="form-control" id="1" name="name" value="<?= htmlspecialchars($row["name"]) ?>" required>
                    </div>
                    <div class=" col-6">
                        <label for="2" class="form-label">Description</label>
                        <input type="text" class="form-control" id="2" name="desc" value="<?=htmlspecialchars($row["description"])?>" required>
                    </div>

                    <button type="submit" name="update" class="btn btn-outline-success col-1" style="height: 40px; margin-top: 31px;"
                        name="add"><i class="fa-solid fa-rotate"></i> Update</button>
                </form>
            </div>
        </div>
    </div>
</div>