<aside class="sidebar">
    <a class="brand" href="<?= $adminUrl ?>/dashboard.php"><b>The</b>Programming news</a>
    <a class="item <?= $page === 'home' ? 'active' : '' ?>" href="<?= $adminUrl ?>/dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
    <a class="item <?= $page === 'post' ? 'active' : '' ?>" href="<?= $adminUrl ?>/posts.php"><i class="fa-solid fa-newspaper"></i> Articles</a>
    <a class="item <?= $page === 'cat' ? 'active' : '' ?>" href="<?= $adminUrl ?>/categories.php"><i class="fa-solid fa-layer-group"></i> Categories</a>
    <a class="item <?= $page === 'comm' ? 'active' : '' ?>" href="<?= $adminUrl ?>/comments.php"><i class="fa-solid fa-comments"></i> Comments</a>
    <hr class="border-secondary my-3">
    <a class="item" href="<?= $siteUrl ?>/index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View site</a>
    <a class="item" href="<?= $siteUrl ?>/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log out</a>
</aside>
