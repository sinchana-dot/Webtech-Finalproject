<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Article | TechNews</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="container mt-4">

    <h1>Add New Article</h1>

    <?php if (!empty($message)): ?>
        <div class="alert alert-danger">
            <?= esc($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= site_url('admin/add') ?>">

        <?= csrf_field() ?>

        <label class="form-label">Title</label>

        <input name="title"
               class="form-control mb-3"
               required>

        <label class="form-label">Content</label>

        <textarea name="content"
                  class="form-control mb-3"
                  rows="5"
                  required></textarea>

        <label class="form-label">Category</label>

        <select name="category_id"
                class="form-select mb-3"
                required>

            <option value="">Choose category</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= (int)$category['category_id'] ?>">
                    <?= esc($category['category_name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button class="btn btn-success" type="submit">
            Add Article
        </button>

        <a href="<?= site_url('admin') ?>"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</body>
</html>