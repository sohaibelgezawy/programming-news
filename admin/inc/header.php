<?php
// Shared admin header. Works from admin/, admin/categories/, admin/comment/ and admin/posts/inc/.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$adminUrl = preg_replace('#/(categories|comment|posts(/inc)?)$#', '', str_replace('\\', '/', dirname($_SERVER["SCRIPT_NAME"])));
$siteUrl  = rtrim(dirname($adminUrl), '/\\');

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: $siteUrl/login.php");
    exit;
}

$pagetitle = trim($pagetitle ?? "Dashboard");
$page      = $page ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pagetitle) ?> | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root{--navy:#0b1f3a;--red:#d7263d;--line:#e4e7ec}
        body{font-family:'Archivo',system-ui,sans-serif;background:#f2f4f7;color:#101828}
        .admin-shell{display:flex;min-height:100vh}
        .sidebar{width:250px;flex:none;background:var(--navy);color:#cbd5e1;padding:1.5rem 1rem;position:sticky;top:0;height:100vh}
        .sidebar .brand{color:#fff;font-weight:900;font-size:1.3rem;letter-spacing:-.03em;text-decoration:none;display:block;margin-bottom:2rem;padding:0 .5rem}
        .sidebar .brand b{background:var(--red);padding:0 .3rem;border-radius:4px;margin-right:.2rem}
        .sidebar a.item{display:flex;align-items:center;gap:.75rem;padding:.7rem .9rem;border-radius:8px;color:#cbd5e1;text-decoration:none;font-weight:600;margin-bottom:.25rem}
        .sidebar a.item:hover{background:rgba(255,255,255,.08);color:#fff}
        .sidebar a.item.active{background:var(--red);color:#fff}
        .main{flex:1;min-width:0;padding:2rem}
        .page-title{font-weight:800;letter-spacing:-.02em}
        .card{border:1px solid var(--line);border-radius:10px;box-shadow:none}
        .card-header{background:#fff;font-weight:700;border-bottom:1px solid var(--line)}
        .stat{display:flex;align-items:center;gap:1rem}
        .stat .ico{width:48px;height:48px;border-radius:10px;background:#fde8eb;color:var(--red);display:flex;align-items:center;justify-content:center;font-size:1.2rem}
        .stat .num{font-size:1.7rem;font-weight:800;line-height:1}
        .table th{font-size:.8rem;color:#667085;white-space:nowrap}
        .thumb{width:80px;height:56px;object-fit:cover;border-radius:6px}
        @media (max-width:900px){.admin-shell{flex-direction:column}.sidebar{width:100%;height:auto;position:static}.main{padding:1rem}}
    </style>
</head>
<body>
<div class="admin-shell">
    <?php include __DIR__ . "/nav.php"; ?>
    <main class="main">
