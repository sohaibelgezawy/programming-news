<?php
include("../../config/config.php");

$id = $_GET["id"] ;

$stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
$stmt->execute([$id]);

header('Location: ../comments.php');
exit;
?>