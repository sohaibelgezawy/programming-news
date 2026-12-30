<?php
include("../../config/config.php");

$id = $_GET["id"] ;

$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$id]);

header('Location: ../categories.php');
exit;
?>