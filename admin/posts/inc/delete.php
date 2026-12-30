<?php
include("../../../config/config.php");

$id = $_GET["id"] ;


$stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();


$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);


if ($product && !empty($product["image"])) {
    $imagePath = '../../uploads/' . basename($product["image"]);
    unlink($imagePath);
}


header('Location: ../../posts.php');
exit;
?>