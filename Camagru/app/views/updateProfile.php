<?php
    $title = "Camagru - Update Profile";
    ob_start();
?>

<div class="auth-shell auth-settings-shell">
    <div class="auth-settings-layout">
        <aside class="auth-settings-sidebar">
            <div class="auth-settings-sidebar-header">
                <p class="auth-settings-kicker">Settings</p>
                <h2 class="auth-title auth-settings-title">Profile</h2>
            </div>

            <nav class="auth-settings-nav" aria-label="Profile Settings">
                <a class="auth-settings-link active" href="#update-profile-one">Update Profile</a>
                <a class="auth-settings-link" href="#update-profile-two">Change Password</a>
                <a class="auth-settings-link" href="#update-profile-three">Notifications</a>
            </nav>
        </aside>

        <div class="auth-settings-content">
            <section class="auth-setting-panel active" id="update-profile-one">
                <form method="POST" action="/updateProfile" class="auth-form">
                    <div class="auth-header">
                        <h2 class="auth-title">Update Profile</h2>
                    </div>

                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="auth-field">
                        <label for="username">Username</label>
                        <input type="text" class="auth-input" id="username" name="username" value="<?= htmlspecialchars($username ?? '') ?>" required minlength="3">
                        <span class="auth-input-error" id="username_error"></span>
                    </div>

                    <div class="auth-field">
                        <label for="email">Email Address</label>
                        <input type="email" class="auth-input" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                        <span class="auth-input-error" id="email_error"></span>
                    </div>

                    <button type="submit" class="auth-submit" disabled>Update</button>
                </form>
            </section>

            <section class="auth-setting-panel" id="update-profile-two">
                <form method="POST" action="/updatePassword" class="auth-form">
                    <div class="auth-header">
                        <h2 class="auth-title">Change Password</h2>
                    </div>

                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="auth-field">
                        <label for="current_password">Current Password</label>
                        <input type="password" class="auth-input" id="current_password" name="current_password" required minlength="8">
                        <span class="auth-input-error" id="current_password_error"></span>
                    </div>

                    <div class="auth-field">
                        <label for="password">New Password</label>
                        <input type="password" class="auth-input" id="new_password" name="new_password" required minlength="8">
                        <div class="strength-bar"></div>
                        <small class="strength-text"></small>
                        <span class="auth-input-error" id="new_password_error"></span>
                        <small>New password must contain 8 chars, 1 uppercase, 1 number and 1 special character</small>

                    </div>

                    <div class="auth-field">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" class="auth-input" id="confirm_password" name="confirm_password" required minlength="8">
                        <span class="auth-input-error" id="confirm_password_error"></span>
                        <small>Confirm password must match the new password</small>        
                    </div>

                    <button type="submit" class="auth-submit" disabled>Update</button>
                </form>
            </section>

            <section class="auth-setting-panel" id="update-profile-three">
                <form method="POST" action="/updateNotifications" class="auth-form">
                    <div class="auth-header">
                        <h2 class="auth-title">Notifications</h2>
                    </div>

                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="auth-field auth-checkbox-field">
                        <label for="notifications">Allow Notification Emails</label>
                        <input type="checkbox" class="auth-checkbox" id="notifications" name="notifications" value="1" <?= isset($notifications) && $notifications ? 'checked' : '' ?>>
                    </div>

                    <button type="submit" class="auth-submit">Update</button>
                </form>
            </section>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const links = document.querySelectorAll('.auth-settings-link');
        const panels = document.querySelectorAll('.auth-setting-panel');

        links.forEach(link => {
            link.addEventListener('click', (event) => {
                event.preventDefault();

                const targetId = link.getAttribute('href');
                const targetPanel = document.querySelector(targetId);

                if (!targetPanel) {
                    return;
                }

                links.forEach(item => item.classList.toggle('active', item === link));
                panels.forEach(panel => panel.classList.toggle('active', panel === targetPanel));
            });
        });
    });
</script>

<?php require(__DIR__ . '/../templates/layout.php'); ?>