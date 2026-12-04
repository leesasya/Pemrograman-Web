<?php
require dirname(__DIR__) . '/app/bootstrap.php';

try {
    if (current_user()) {
        redirect('dashboard.php');
    }
} catch (Throwable $error) {
    error_log($error->getMessage());
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Login</title>
        <link rel="stylesheet" href="assets/login.css" />
        <script src="assets/app.js" defer></script>
    </head>
    <body>
        <main class="login-box">
            <h1>Login</h1>
            <?php if ($flash): ?>
                <p
                    class="message <?= $flash['type'] === 'success' ? 'success' : 'error' ?>"
                    role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>"
                >
                    <?= e($flash['message']) ?>
                </p>
            <?php endif; ?>
            <form action="login.php" method="post" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    autocomplete="username"
                    maxlength="64"
                    value="<?= e($flash['username'] ?? '') ?>"
                    required
                />
                <label for="password">Password</label>
                <div class="password-field">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        maxlength="1024"
                        required
                    />
                    <button
                        type="button"
                        class="password-toggle"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                        hidden
                    >
                        Lihat
                    </button>
                </div>
                <button type="submit" class="submit-button">Masuk ke portal</button>
            </form>
        </main>
    </body>
</html>
