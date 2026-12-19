<?php $title = 'Camagru - Inscription Success !' ?>

<?php 
    ob_start();
?>

<div class="auth-shell">
    <div class="auth-success-card">
        <h2 class="auth-title">Inscription Success !</h2>
        <p>An email has been sent to you. Click the link to activate your account.</p>
        <a class="auth-link-btn" href="/login">Return to login</a>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php require(__DIR__ . '/../templates/layout.php'); ?>