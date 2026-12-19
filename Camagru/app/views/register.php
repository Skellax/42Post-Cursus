<?php $title = "Camagru"; ?>
<?php
ob_start();
?>

<div class="auth-shell">
    <div class="auth-card">
        <?php if (!empty($errors)): ?>
            <div class="auth-alert" role="alert">
                <ul>
                    <?php foreach($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/registered" method="POST" class="auth-form">
            <div class="auth-header">
                <h2 class="auth-title">Registration Form</h2>
            </div>

            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="auth-field">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" class="auth-input" required minlength="3">
                <small>Username must be at least 3 characters long.</small>
                <span class="auth-input-error" id="username_error"></span>
            </div>

            <div class="auth-field">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="auth-input" placeholder="you@example.com" required>
                <small>Please enter a valid email address.</small>
                <span class="auth-input-error" id="email_error"></span>
            </div>

            <div class="auth-field">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" class="auth-input" placeholder="minimum 8 characters, 1 uppercase and 1 number" required minlength="8">
                <small>Password must be at least 8 characters long and include 1 uppercase letter and 1 number.</small>
                <span class="auth-input-error" id="password_error"></span>
                <div class="strength-bar"></div>
                <small class="strength-text"></small>
            </div>

            <button type="submit" class="auth-submit" disabled>Register</button>
        </form>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php require(__DIR__ . '/../templates/layout.php'); ?>
