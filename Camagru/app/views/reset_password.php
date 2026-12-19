<?php 
    $title = "Camagru - Reset Password";
    ob_start();
?>

<div class="auth-shell">
    <div class="auth-card">
        <form method="POST" action="/passwordReseted" class="auth-form">
            <div class="auth-header">
                <h2 class="auth-title">Reset Password</h2>
            </div>

            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="auth-field">
                <label for="password">New Password</label>
                <input type="password" class="auth-input" id="password" name="password" required minlength="8">
                <small>Password must be at least 8 characters long and include 1 uppercase letter, 1 number and 1 special character.</small>
                <span class="auth-input-error" id="password_error"></span>
                <div class="strength-bar"></div>
                <small class="strength-text"></small>
            </div>

            <div class="auth-field">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" class="auth-input" id="confirm_password" name="confirm_password" required minlength="8">
                <span class="auth-input-error" id="confirm_password_error"></span>
                <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <button type="submit" class="auth-submit disabled" disabled>Reset Password</button>
        </form>
    </div>
</div>

<?php 
    $content = ob_get_clean();
   require(__DIR__ . '/../templates/layout.php');
?>
