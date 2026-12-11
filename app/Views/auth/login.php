<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | TechNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 p-4">

                <h1 class="text-center mb-2">TechNews</h1>

                <p class="text-center text-muted mb-4">
                    Welcome back! Log in to your account.
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?= esc($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?= esc($success) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= site_url('login') ?>">

                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

                <p class="text-center mt-3 mb-0">
                    Don't have an account?
                    <a href="<?= site_url('register') ?>">Register here</a>
                </p>

                <p class="text-center mt-3 mb-0">
                    <a href="<?= site_url('/') ?>">Back to Home</a>
                </p>

            </div>
        </div>
    </div>
</div>

</body>
</html>