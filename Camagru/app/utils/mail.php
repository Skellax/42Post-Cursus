<?php

function build_email_template(string $title, string $greeting, string $content, ?string $buttonText = null, ?string $buttonUrl = null): string
{
    $buttonHtml = '';

    if ($buttonText !== null && $buttonUrl !== null) {
        $buttonHtml = '
            <p style="margin: 0 0 22px; text-align: center;">
                <a href="' . htmlspecialchars($buttonUrl, ENT_QUOTES, 'UTF-8') . '" style="display: inline-block; padding: 14px 24px; background-color: #4f46e5; color: #ffffff; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600;">' . htmlspecialchars($buttonText, ENT_QUOTES, 'UTF-8') . '</a>
            </p>';
    }

    return '
    <html>
        <head>
            <meta charset="utf-8">
            <title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>
        </head>
        <body style="margin: 0; padding: 32px 16px; background-color: #f3f4f6; font-family: Arial, Helvetica, sans-serif; color: #1f2937;">
            <div style="max-width: 560px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; overflow: hidden;">
                <div style="padding: 24px 20px; background: linear-gradient(135deg, #4740c9 0%, #4f46e5 100%); text-align: center;">
                    <h1 style="margin: 0; color: #ffffff; font-size: 30px; letter-spacing: 0.04em;">CaMaGru</h1>
                </div>
                <div style="padding: 32px 24px; text-align: center;">
                    <p style="margin: 0 0 18px; color: #111827; font-size: 18px; line-height: 1.6;">' . $greeting . '</p>
                    ' . $content . '
                    ' . $buttonHtml . '
                </div>
            </div>
        </body>
    </html>
    ';
}

/**
 * Summary of get_mail
 * @param User $user
 * @return bool
 */
function get_mail(User $user): bool
{
    $to = $user->getEmail();
    $activationLink = $_ENV['APP_URL'] . "/activate?token=" . urlencode($user->getToken());
    $subject = 'Validation d\'inscription';

    $content = '
        <p style="margin: 0 0 18px; color: #374151; font-size: 16px; line-height: 1.7;">
            Pour valider ton inscription, clique sur le bouton ci-dessous.
        </p>';

    $message = build_email_template(
        'Validation d\'inscription',
        'Bonjour ' . htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') . ',',
        $content,
        'Activer mon compte',
        $activationLink
    );

    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'From: CaMaGru <no-reply@camagru.com>';
    $headers[] = 'Content-type: text/html; charset=utf-8';

    return mail($to, $subject, $message, implode("\r\n", $headers));
}

function send_reset_password_email(ResetPasswordToken $resetPasswordToken, User $user): bool
{
    $to = $user->getEmail();
    $resetLink = $_ENV['APP_URL'] . "/reset_password?token=" . urlencode($resetPasswordToken->getToken());
    $subject = 'Réinitialisation du mot de passe';

    $content = '
        <p style="margin: 0 0 12px; color: #374151; font-size: 16px; line-height: 1.7;">
            Pour réinitialiser ton mot de passe, clique sur le bouton ci-dessous.
        </p>
        <p style="margin: 0 0 12px; color: #6b7280; font-size: 14px; line-height: 1.6;">
            Le lien est valable pendant 1 heure.
        </p>
        <p style="margin: 0; color: #6b7280; font-size: 14px; line-height: 1.6;">
            Si tu n\'as pas demandé cette réinitialisation, tu peux ignorer ce message.
        </p>';

    $message = build_email_template(
        'Réinitialisation du mot de passe',
        'Bonjour ' . htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') . ',',
        $content,
        'Réinitialiser mon mot de passe',
        $resetLink
    );

    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'From: CaMaGru <no-reply@camagru.com>';
    $headers[] = 'Content-type: text/html; charset=utf-8';

    return mail($to, $subject, $message, implode("\r\n", $headers));
}

function  notifications_comments(User $user, Picture $picture): bool
{
    $to = $user->getEmail();
    $subject = 'Nouvelle notification de commentaire';

    $content = '
        <p style="margin: 0 0 18px; color: #374151; font-size: 16px; line-height: 1.7;">
            Il y a un nouveau commentaire sur ta photo.
        </p>';

    $message = build_email_template(
        'Nouvelle notification de commentaire',
        'Bonjour ' . htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') . ',',
        $content,
        'Voir la photo',
        $_ENV['APP_URL'] . "/viewPicture?picture_id=" . urlencode($picture->getPictureId())
    );

    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'From: CaMaGru <no-reply@camagru.com>';
    $headers[] = 'Content-type: text/html; charset=utf-8';

    return mail($to, $subject, $message, implode("\r\n", $headers));
}