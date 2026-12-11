<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories | TechNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <a href="<?= site_url('/') ?>" class="btn btn-outline-primary mb-4">
        Back to Home
    </a>

    <h1 class="mb-4">News Categories</h1>

    <div class="row g-3">

        <?php foreach ($categories as $category): ?>

            <div class="col-md-6">
                <div class="card h-100 p-3 shadow-sm">

                    <h2 class="h4">
                        <?= esc($category['category_name']) ?>
                    </h2>

                    <p>
                        <?= esc($category['description'] ?? '') ?>
                    </p>

                    <a class="btn btn-primary align-self-start"
                       href="<?= site_url('search') ?>?category_id=<?= (int)$category['category_id'] ?>">
                        View Articles
                    </a>

                </div>
            </div>

        <?php endforeach; ?>

    </div>

    <?php if (!$categories): ?>
        <p>No categories available yet.</p>
    <?php endif; ?>

</div>

</body>
</html>