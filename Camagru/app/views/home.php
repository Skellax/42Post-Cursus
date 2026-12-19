<?php $title = "Camagru - Gallery" ?>

<?php
    ob_start();
?>


<div class="gallery-shell">
    <div class="gallery-wrapper">
        <header class="gallery-header">
            <div>
                <p class="gallery-kicker">Community</p>
                <h1 class="gallery-title">Gallery</h1>
            </div>
        </header>

        <div id="gallery" class="gallery-grid">
            <!-- Gallery images will be dynamically loaded here -->
        </div>

        <div id="pagination" class="gallery-pagination">
            <!-- Pagination controls will be dynamically loaded here -->
        </div>
    </div>
</div>

<?php
    $content = ob_get_clean();
    require(__DIR__ . '/../templates/layout.php');
?>