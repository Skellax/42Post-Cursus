<?php $title = "Camagru" ?>

<?php
    ob_start();
?>

<div class="auth-shell">
    <div class="auth-card">
        <?php if (!empty($errors)) : ?>
            <div class="auth-alert" role="alert">
                <ul>
                    <?php foreach($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/login_sucess" method="POST" class="auth-form">
            <div class="auth-header">
                <h2 class="auth-title">Login</h2>
            </div>

            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="auth-field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="auth-input">
            </div>

            <div class="auth-field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="auth-input" />
            </div>

            <button type="submit" class="auth-submit">Login</button>

            <div class="auth-links">
                <p class="auth-text">Not registered yet?</p>
                <a class="auth-link" href="/register">Click on this link.</a>
                <p class="auth-text">Forgot your password?</p>
                <a class="auth-link" href="/forgot_password">Click on this link.</a>
            </div>
        </form>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php require(__DIR__ . '/../templates/layout.php'); ?>
