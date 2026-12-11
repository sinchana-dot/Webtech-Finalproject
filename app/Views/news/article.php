<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($article['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container py-4">

    <h1>TechNews</h1>

    <a href="<?= site_url('/') ?>">Home</a>

    <hr>

    <h2><?= esc($article['title']) ?></h2>

    <p class="text-muted">
        Published: <?= esc($article['created_at']) ?>
    </p>

    <p><?= nl2br(esc($article['content'])) ?></p>

    <a href="<?= site_url('/') ?>" class="btn btn-primary">
        Back to Home
    </a>

</div>
</body>
</html>