<?php
 $title = "Camagru - Editor";
 ob_start();
?>


<div class="editor-shell">
    <div class="editor-layout">
        <div class="editor-main-column">
            <div id="webcam-preview" class="editor-stage" style="max-width:1200px; aspect-ratio: 4 / 3;">
                <div id="webcam-params" class="position-absolute text-center text-white p-3" style="top:50%; left:50%; transform:translate(-50%, -50%); z-index: 3;">
                    <p class="mb-2">Activate the webcam</p>
                    <button id="activate-webcam-btn" class="btn activate-webcam-btn">Activate</button>
                    <p class="mt-3 mb-2">Or upload an image</p>
                    <div class="form-group mb-0">
                        <input type="file" id="upload-background-btn" class="form-control-file text-white" accept="image/*" draggable="true" placeholder="Upload an image">
                    </div>
                </div>

                <video id="webcam" class="position-absolute w-100 h-100" style="top:0; left:0;" autoplay></video>
                <canvas id="preview-canvas" class="position-absolute w-100 h-100" style="top:0; left:0;"></canvas>
            </div>

            <div class="editor-actions" style="max-width:1200px;">
               <button id="stop-webcam-btn" class="btn btn-danger d-flex align-items-center justify-content-center gap-2 editor-action-btn" type="button">
                   <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><g stroke-width="0"></g><g stroke-linecap="round" stroke-linejoin="round"></g><g><rect x="1" y="1" width="14" height="14" fill="#ffffff"></rect></g></svg>
                   <span>Reset</span>
               </button>
               <button id="stop-background-btn" class="btn editor-secondary-btn" type="button">
                   Reset stickers
               </button>
            </div>

            <div class="editor-toolbar" style="max-width:1200px;">
               <button id="prev-filters" class="btn editor-arrow-btn" disabled>
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="20" height="20"><path fill="rgb(255, 255, 255)" d="M201.4 297.4C188.9 309.9 188.9 330.2 201.4 342.7L361.4 502.7C373.9 515.2 394.2 515.2 406.7 502.7C419.2 490.2 419.2 469.9 406.7 457.4L269.3 320L406.6 182.6C419.1 170.1 419.1 149.8 406.6 137.3C394.1 124.8 373.8 124.8 361.3 137.3L201.3 297.3z"/></svg>
               </button>
               <div id="filters-container" class="editor-filters">
                   <!-- Filters will be dynamically loaded here -->
               </div>
               <button id="next-filters" class="btn editor-arrow-btn" disabled>
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="20" height="20"><path fill="rgb(255, 255, 255)" d="M438.6 342.7C451.1 330.2 451.1 309.9 438.6 297.4L278.6 137.3C266.1 124.8 245.8 124.8 233.3 137.3C220.8 149.8 220.8 170.1 233.3 182.6L370.7 320L233.4 457.4C220.9 469.9 220.9 490.2 233.4 502.7C245.9 515.2 266.2 515.2 278.7 502.7L438.7 342.7z"/></svg>
               </button>
            </div>

            <button id="capture-btn" class="btn editor-capture-btn" type="button" disabled>Capture</button>
        </div>

        <div class="editor-side-column">
            <div class="editor-gallery" style="max-width:360px;">
               <h3 class="editor-gallery-title">Your pictures</h3>
               <div class="editor-gallery-list">
                   <button id="prev-pictures" class="btn editor-gallery-btn" disabled>
                       <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="18" height="18"><path fill="rgb(255, 255, 255)" d="M297.4 201.4C309.9 188.9 330.2 188.9 342.7 201.4L502.7 361.4C515.2 373.9 515.2 394.2 502.7 406.7C490.2 419.2 469.9 419.2 457.4 406.7L320 269.3L182.6 406.6C170.1 419.1 149.8 419.1 137.3 406.6C124.8 394.1 124.8 373.8 137.3 361.3L297.3 201.3z"/></svg>
                   </button>
                   <div id="pictures-container" class="editor-gallery-container">
                       <!-- Pictures will be dynamically loaded here -->
                   </div>
                   <button id="next-pictures" class="btn editor-gallery-btn" disabled>
                       <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="18" height="18"><path fill="rgb(255, 255, 255)" d="M342.7 438.6C330.2 451.1 309.9 451.1 297.4 438.6L137.3 278.6C124.8 266.1 124.8 245.8 137.3 233.3C149.8 220.8 170.1 220.8 182.6 233.3L320 370.7L457.4 233.4C469.9 220.9 490.2 220.9 502.7 233.4C515.2 245.9 515.2 266.2 502.7 278.7L342.7 438.7z"/></svg>
                   </button>
               </div>
            </div>
        </div>
    </div>
</div>


<?php
    $content = ob_get_clean();
    require(__DIR__ . '/../templates/layout.php');
?>
