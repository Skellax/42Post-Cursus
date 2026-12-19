<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    
    <?php foreach ($cssFiles ?? [] as $cssFile): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($cssFile) ?>?v=<?= time() ?>">
    <?php endforeach; ?>
    <style>
        .app-shell-container,
        .app-content .container {
            width: 100%;
            max-width: 95%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .app-content .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (max-width: 1199.98px) {
            .app-shell-container,
            .app-content .container {
                max-width: 97%;
                padding-left: 0.875rem;
                padding-right: 0.875rem;
            }
        }

        @media (max-width: 767.98px) {
            .app-shell-container,
            .app-content .container {
                max-width: 100%;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            .app-content .container-fluid {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
        }
    </style>
</head>
<body id="body" class="bg-light d-flex flex-column min-vh-100 ">
    <?php include(__DIR__ . '/header.php'); ?>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div id="toast" class="toast-notification <?= !empty($_SESSION['flash']['success']) ? 'success' : 'error' ?>">
            <?= htmlspecialchars($_SESSION['flash']['success'] ?? $_SESSION['flash']['error'] ?? '') ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <main class="flex-fill app-content">      
        <?= $content ?? '' ?>
    </main>

    <?php include(__DIR__ . '/footer.php'); ?>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.bundle.min.js"></script>
    <?php foreach ($jsFiles ?? [] as $jsFile): ?>
        <script src="<?= htmlspecialchars($jsFile) ?>?v=<?= time() ?>"></script>
    <?php endforeach; ?>
</body>
</html>