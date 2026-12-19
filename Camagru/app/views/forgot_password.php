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

        <form action="/mail_reset_password" method="POST" class="auth-form">
            <div class="auth-header">
                <h2 class="auth-title">Reset Password</h2>
            </div>

            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="auth-field">
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" class="auth-input" required>
            </div>

            <button type="submit" class="auth-submit">Reset Password</button>
        </form>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php require(__DIR__ . '/../templates/layout.php'); ?>
