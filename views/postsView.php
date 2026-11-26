<?php include 'views/layout/header.php'; ?>

<form method="GET" class="d-flex gap-2 mb-4">
    <input type="text" name="query" class="form-control" placeholder="Пошук за назвою..." value="<?= htmlspecialchars($query ?? '') ?>">
    <button type="submit" class="btn btn-primary">Знайти</button>
    <a href="index.php" class="btn btn-outline-secondary">Скинути</a>
</form>

<?php foreach ($posts as $post): ?>
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h2 class="h5"><?= htmlspecialchars($post->title) ?></h2>
                <span class="badge bg-secondary"><?= htmlspecialchars($post->createdAt) ?></span>
            </div>
            <div class="mt-2"><?= $parsedown->text($post->content) ?></div>
        </div>
    </div>
<?php endforeach; ?>

<?php include 'views/layout/footer.php'; ?>