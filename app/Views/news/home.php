<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNews Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex flex-wrap gap-3">

        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">
            TechNews
        </a>

        <div class="d-flex flex-wrap align-items-center gap-3">

            <a class="text-white text-decoration-none"
               href="<?= site_url('/') ?>">Home</a>

            <a class="text-white text-decoration-none"
               href="<?= site_url('category') ?>">Category</a>

            <a class="text-white text-decoration-none"
               href="<?= site_url('search') ?>">Search</a>

            <?php if (session()->get('role')): ?>

                <?php if (session()->get('role') === 'admin'): ?>

                    <a class="btn btn-warning btn-sm"
                       href="<?= site_url('admin') ?>">
                        Admin Dashboard
                    </a>

                <?php endif; ?>

                <form method="POST"
                      action="<?= site_url('logout') ?>"
                      class="m-0">

                    <?= csrf_field() ?>

                    <button class="btn btn-outline-light btn-sm"
                            type="submit">
                        Logout
                    </button>

                </form>

            <?php else: ?>

                <a class="btn btn-primary btn-sm"
                   href="<?= site_url('login') ?>">
                    Login
                </a>

            <?php endif; ?>

        </div>

    </div>
</nav>

<header class="bg-primary text-white py-5">
    <div class="container">

        <h1 class="display-5 fw-bold">
            Welcome to TechNews!
        </h1>

        <?php if (session()->get('name')): ?>

            <h4>
                Hello, <?= esc(session()->get('name')) ?>!
            </h4>

        <?php endif; ?>

        <p class="lead mb-0">
            Discover the latest technology news,
            innovations and updates.
        </p>

    </div>
</header>

<main class="container py-5">

    <h2 class="fw-bold mb-4">Latest News</h2>

    <div class="row g-4">

        <?php if (!empty($articles)): ?>

            <?php foreach ($articles as $article): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <h4 class="card-title">
                                <?= esc($article['title']) ?>
                            </h4>

                            <p class="card-text">
                                <?= nl2br(esc(mb_strimwidth(
                                    $article['content'],
                                    0,
                                    200,
                                    '...'
                                ))) ?>
                            </p>

                            <p class="small text-muted">
                                Published:
                                <?= esc($article['created_at']) ?>
                            </p>

                            <a class="btn btn-primary"
                               href="<?= site_url('article/' . (int)$article['article_id']) ?>">
                                Read More
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No articles yet.</p>

        <?php endif; ?>

    </div>

</main>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">
        &copy; <?= date('Y') ?> TechNews.
        All rights reserved.
    </p>
</footer>

</body>
</html>