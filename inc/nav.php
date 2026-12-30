<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center py-2">
        <span><i class="fa-regular fa-calendar me-1"></i> <?= date("l, F j, Y") ?></span>
        <span class="d-none d-sm-inline">
            <?php if ($isUser): ?>
                <i class="fa-regular fa-user me-1"></i> <?= htmlspecialchars($_SESSION["username"]) ?>
                &nbsp;|&nbsp; <?php if ($isAdmin): ?><a href="admin/dashboard.php">Dashboard</a> &nbsp;|&nbsp; <?php endif; ?><a href="logout.php">Log out</a>
            <?php else: ?>
                <a href="login.php">Log in</a> &nbsp;|&nbsp; <a href="register.php">Sign up</a>
            <?php endif; ?>
        </span>
    </div>
</div>

<nav class="main-nav navbar navbar-expand-lg p-0">
    <div class="container">
        <a class="brand navbar-brand py-3" href="index.php"><b>The</b>Programming news</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-lg-4 me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'home' ? 'active' : '' ?>" href="index.php">Latest</a>
                </li>
                <?php if ($isUser): foreach (array_slice($cats, 0, 5) as $c): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?cat=<?= (int)$c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></a>
                    </li>
                <?php endforeach; endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'contact' ? 'active' : '' ?>" href="contact.php">Contact</a>
                </li>
            </ul>
            <div class="d-lg-none pb-3">
                <?php if ($isUser): ?>
                    <a href="logout.php" class="btn btn-ink w-100">Log out</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-ink w-100 mb-2">Log in</a>
                    <a href="register.php" class="btn btn-news w-100">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
