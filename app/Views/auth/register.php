<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | TechNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm mx-auto p-4" style="max-width:520px">

        <h1 class="text-center mb-4">Create an Account</h1>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= esc($messageType) ?>">
                <?= esc($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= site_url('register') ?>">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name"
                       class="form-control"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email"
                       class="form-control"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control"
                       minlength="8" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password"
                       class="form-control"
                       minlength="8" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Register
            </button>

        </form>

        <p class="text-center mt-3 mb-0">
            Already have an account?
            <a href="<?= site_url('login') ?>">Log in</a>
        </p>

        <p class="text-center mt-3 mb-0">
            <a href="<?= site_url('/') ?>">Back to Home</a>
        </p>

    </div>
</div>

</body>
</html>