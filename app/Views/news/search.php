<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search News | TechNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <a href="<?= site_url('/') ?>" class="btn btn-outline-primary mb-4">
        Back to Home
    </a>

    <h1 class="mb-4">Search TechNews</h1>

    <form method="GET" action="<?= site_url('search') ?>"
          class="d-flex gap-2 mb-4">

        <input type="search"
               name="q"
               class="form-control"
               placeholder="Search articles..."
               value="<?= esc($search, 'attr') ?>">

        <?php if ($categoryId > 0): ?>
            <input type="hidden" name="category_id"
                   value="<?= $categoryId ?>">
        <?php endif; ?>

        <button class="btn btn-primary" type="submit">
            Search
        </button>

    </form>

    <h2 class="h4 mb-3">
        <?= ($search !== '' || $categoryId > 0)
            ? 'Search Results' : 'Latest Articles' ?>
    </h2>

    <?php if (count($articles) > 0): ?>

        <?php foreach ($articles as $article): ?>

            <div class="card shadow-sm mb-3">
                <div class="card-body">

                    <h3 class="h5">
                        <?= esc($article['title']) ?>
                    </h3>

                    <p>
                        <?= nl2br(esc(mb_strimwidth(
                            $article['content'], 0, 220, '...'
                        ))) ?>
                    </p>

                    <small class="text-muted">
                        Published: <?= esc($article['created_at']) ?>
                    </small>

                    <div class="mt-3">
                        <a class="btn btn-sm btn-outline-primary"
                           href="<?= site_url('article/' . $article['article_id']) ?>">
                            Read More
                        </a>
                    </div>

                </div>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No articles found. Try another search.</p>

    <?php endif; ?>

</div>

</body>
</html>