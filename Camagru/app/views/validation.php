<?php 
    $title = 'Camagru';
    ob_start();
?>

<div class="auth-shell">
    <div class="auth-success-card">
        <h2 class="auth-title">Validation Reussi !</h2>
        <p>Votre compte a été activé avec succès.</p>
        <a class="auth-link-btn" href="/login">Retourner sur login</a>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php require(__DIR__ . '/../templates/layout.php'); ?>