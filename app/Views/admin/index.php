<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | TechNews</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">
            TechNews Admin
        </a>

        <a class="btn btn-outline-light btn-sm"
           href="<?= site_url('/') ?>">
            View Website
        </a>
    </div>
</nav>

<main class="container py-5">

    <h1 class="mb-4">Admin Dashboard</h1>

    <a href="<?= site_url('admin/add') ?>"
       class="btn btn-success mb-3">
        Add New Article
    </a>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            Published Articles
        </div>

        <div class="card-body">

            <?php if ($articles): ?>

                <div class="table-responsive">

                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($articles as $article): ?>

                            <tr>
                                <td><?= (int)$article['article_id'] ?></td>

                                <td><?= esc($article['title']) ?></td>

                                <td><?= esc($article['category_name'] ?? 'Uncategorised') ?></td>

                                <td><?= esc($article['created_at'] ?? '') ?></td>

                                <td>
                                    <a href="<?= site_url('admin/edit/' . $article['article_id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="<?= site_url('admin/delete/' . $article['article_id']) ?>"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this article?');">

                                        <?= csrf_field() ?>

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>

                </div>

            <?php else: ?>

                <p>No articles found.</p>

            <?php endif; ?>

        </div>
    </div>

</main>

</body>
</html>