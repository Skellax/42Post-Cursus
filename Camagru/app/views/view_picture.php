<?php $title = "Picture Info";
    ob_start();
?>

<div class="viewpicture-shell">
    <div class="viewpicture-layout">
        <section id="picture-info" class="viewpicture-media-panel" aria-live="polite">
            <!-- Image et informations ajoutées dynamiquement -->
        </section>

        <aside id="picture-comments" class="viewpicture-sidebar-panel">
            <?php if (isset($_SESSION['user_id'])) : ?>
                <form id="comment-form" class="viewpicture-comment-form" method="post" action="/addComment">
                    <div class="viewpicture-form-group">
                        <label for="comment">Add a comment</label>
                        <textarea id="comment" name="comment" rows="4" required></textarea>
                    </div>
                    <div id="counter" class="counter-words">
                        0/100
                    </div>
                    <button id="submit-comment" type="submit" class="viewpicture-submit-btn disabled">Submit</button>
                </form>
            <?php endif; ?>

            <div class="viewpicture-comments-header">
                <h2>Comments</h2>
            </div>
            <div id="comments" class="viewpicture-comments-list">
                <!-- Les commentaires seront ajoutés dynamiquement ici -->
            </div>
        </aside>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php require(__DIR__ . '/../templates/layout.php'); ?>
