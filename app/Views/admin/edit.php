<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Article | TechNews</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h1 class="mb-4">Edit Article</h1>

    <?php if (!empty($message)): ?>
        <div class="alert alert-danger">
            <?= esc($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="<?= site_url('admin/edit/' . $article['article_id']) ?>">

        <?= csrf_field() ?>

        <label class="form-label">Title</label>

        <input type="text"
               name="title"
               class="form-control mb-3"
               value="<?= esc($article['title']) ?>"
               required>

        <label class="form-label">Content</label>

        <textarea name="content"
                  class="form-control mb-3"
                  rows="5"
                  required><?= esc($article['content']) ?></textarea>

        <label class="form-label">Category</label>

        <select name="category_id"
                class="form-select mb-3"
                required>

            <?php foreach ($categories as $category): ?>

                <option value="<?= (int)$category['category_id'] ?>"
                    <?= $category['category_id'] == $article['category_id']
                        ? 'selected' : '' ?>>

                    <?= esc($category['category_name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit" class="btn btn-primary">
            Update Article
        </button>

        <a href="<?= site_url('admin') ?>"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

</body>
</html>