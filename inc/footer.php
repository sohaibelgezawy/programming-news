<footer class="site-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="brand text-white mb-2" style="font-size:1.5rem"><b>The</b>Programming news</div>
                <p class="mb-0" style="max-width:42ch">Fresh reporting on the stories that matter, updated as they happen.</p>
            </div>
            <div class="col-6 col-md-3">
                <h5 class="text-white fs-6 mb-3">Sections</h5>
                <ul class="list-unstyled mb-0">
                    <?php foreach (array_slice($cats ?? [], 0, 5) as $c): ?>
                        <li class="mb-1"><a href="index.php?cat=<?= (int)$c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h5 class="text-white fs-6 mb-3">The site</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="index.php">Latest news</a></li>
                    <li class="mb-1"><a href="contact.php">Contact us</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <small>&copy; <?= date("Y") ?> The Programming news. All rights reserved.</small>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
