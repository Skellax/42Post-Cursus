let offsetFilters = 0; // décalage pour la pagination des filtres
const limitFilters = 5; // nombre maximum de filtres à charger par page
let offsetPictures = 0; // décalage pour la pagination des images
let limitPictures = 3; // nombre maximum d'images à charger par page 5 sur grand écran, 1 sur petit écran

const canvas = document.getElementById("preview-canvas"); // canevas de prévisualisation
const ctx = canvas.getContext("2d"); // contexte de rendu 2D du canevas
const webcamPreview = document.getElementById("webcam-preview"); // conteneur de prévisualisation de la webcam
let activeCanvas = false; // indique si le canevas est actif (utilisé pour la caméra ou l'image de fond)

let backgroundImg = null; // fond canvas si image telechargee



const csrf_token = document.querySelector('meta[name="csrf-token"]').getAttribute('content'); // jeton CSRF pour les requêtes sécurisées

const  STICKER_SIZE = 150;
const MIN_STICKER_SIZE = 25;
const MAX_STICKER_SIZE = 500;
let SIZE = 1; // facteur de taille pour les stickers

let currentDrag = {
    isActive: false, // indique si un autocollant est en cours de déplacement
    sticker: null, // élément HTML de l'autocollant en cours de déplacement
    src: null, // source de l'autocollant en cours de déplacement
    offsetX: 0, // décalage horizontal entre la souris et le coin supérieur gauche de l'autocollant
    offsetY: 0, // décalage vertical entre la souris et le coin supérieur gauche de l'autocollant
}


let stickers = []; // tableau pour stocker les autocollants placés sur le canevas


document.addEventListener("DOMContentLoaded", () => {
    loadFilters();
    loadGallery();
});




/**
 * Redimensionne le canevas pour correspondre à la taille de l'aperçu de la webcam ou de l'image de fond
 */
function resizeCanvasToDisplaySize() {
    if (!canvas || !webcamPreview) return;

    const rect = webcamPreview.getBoundingClientRect();
    const dpr = window.devicePixelRatio || 1;
    const displayWidth = Math.max(1, Math.round(rect.width * dpr));
    const displayHeight = Math.max(1, Math.round(rect.height * dpr));

    if (canvas.width !== displayWidth || canvas.height !== displayHeight) {
        canvas.width = displayWidth;
        canvas.height = displayHeight;
    }
}



/* -------------------------------------------------------
   FETCH DES STICKERS
   Cette section contient les fonctions pour charger et afficher les filtres disponibles, 
   ainsi que pour gérer la pagination des filtres.
-------------------------------------------------------- */

/**
 * Charge les filtres
 */

async function loadFilters() {
    try {
        const response = await fetch(`/getFilters&limit=${limitFilters}&offset=${offsetFilters}`);
        if (!response.ok) throw new Error("Failed to fetch filters");

        const data = await response.json();
        displayFilters(data.filters);
        updatePaginationFilters(data.count);

    } catch (error) {
        console.error("Error loading filters:", error);
    }
}

/**
 * @param {Array} filters - Liste des filtres à afficher
 * Affiche les filtres disponibles dans le conteneur des filtres
 */

function displayFilters(filters) {
    const filtersContainer = document.getElementById("filters-container");
    filtersContainer.innerHTML = "";

    filters.forEach(filter => {
        const img = document.createElement("img");
        img.src = filter;
        img.className = "editor-filter-image";
        img.style.width = "100px";
        img.style.height = "100px";
        img.style.objectFit = "contain";
        img.style.flex = "0 0 auto";
        filtersContainer.appendChild(img);

        img.addEventListener("mousedown", (e) => {
            e.preventDefault();
            startDrag(filter);
        });
    });
}



/************************************************
 * FETCH DE LA GALERIE DE L'UTILISATEUR CONNECTÉ
 ***********************************************/

/***
 * Charge la galerie de l'utilisateur connecté
 */

async function loadGallery() {
    try {
        const response = await fetch(`/getGalleryForUserId&limit=${limitPictures}&offset=${offsetPictures}`);
        const result = await response.json();
        if (result.pictures) {
            displayGallery(result.pictures);
            updatePaginationGallery(result.count);
        }
    } catch (error) {
        console.error("Error loading gallery:", error);
        showToast("Failed to load gallery", "error");
    }
}


/**
 * Affiche la galerie de l'utilisateur connecté
 * @param {Array} pictures - Liste des images de la galerie
 */
function displayGallery(pictures) {
    const galleryContainer = document.getElementById("pictures-container");
    if (!galleryContainer) return;
    galleryContainer.innerHTML = "";
    pictures.forEach(picture => {
        const div = document.createElement("div");
        div.style.width = "fit-content";
        div.style.display = "inline-block";
        div.style.position = "relative";
        galleryContainer.appendChild(div);
        const img = document.createElement("img");
        img.src = picture.file_path;
        img.className = "editor-gallery-image";
        img.style.width = "100%"; // image responsive dans la galerie
        img.style.height = "100%"; // image responsive dans la galerie
        img.style.objectFit = "contain";
        img.style.flex = "0 0 auto";
        div.appendChild(img);
        addDeleteButton(div, picture.picture_id);
    });
}

function addDeleteButton(div, picture_id) {
    const deleteButton = document.createElement("button");
    deleteButton.textContent = "X";
    deleteButton.className = "editor-delete-btn";
    deleteButton.style.position = "absolute";
    deleteButton.style.top = "0px";
    deleteButton.style.left = "0px";
    deleteButton.addEventListener("click", (event) => {
        event.preventDefault();
        event.stopPropagation();

        createAlert("Are you sure you want to delete this picture?", async () => {
            try {
                const response = await fetch(`/deletePicture`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-Token": csrf_token
                    },
                    body: JSON.stringify({ picture_id: picture_id })
                });
                const result = await response.json();
                if (result.success) {
                    div.remove();
                    showToast("Picture deleted successfully", "success");
                } else {
                    showToast("Failed to delete picture", "error");
                }
            } catch (error) {
                console.error("Error deleting picture:", error);
                showToast("Failed to delete picture", "error");
            }
        });
    });
    div.appendChild(deleteButton);
}

/************************************************
 * GESTION DU GLISSER-DÉPOSER DES STICKERS
 ***********************************************/


/**
 * 
 * @param {string} sticker - URL du sticker à faire glisser
 * Démarre le processus de glisser-déposer pour le sticker spécifié
 */
function startDrag( sticker) {
    currentDrag.isActive = true;
    currentDrag.src = sticker;
    
    const currentItem = document.createElement("img");
    currentItem.src = sticker;
    currentItem.className = "editor-drag-sticker";

    currentItem.width = STICKER_SIZE * SIZE;
    currentItem.height = STICKER_SIZE * SIZE;

    webcamPreview.appendChild(currentItem);
    currentDrag.sticker = currentItem;
    currentDrag.offsetX = STICKER_SIZE / 2;
    currentDrag.offsetY = STICKER_SIZE / 2;
    currentItem.width = STICKER_SIZE * SIZE;
    currentItem.height = STICKER_SIZE * SIZE;
}

/**
 * 
 * @param {MouseEvent} e - Événement de mouvement de la souris
 * Déplace le sticker en cours de glisser-déposer en fonction de la position de la souris
 */
function moveSticker(e) {
    if (!currentDrag.isActive) return;

    const rect = webcamPreview.getBoundingClientRect();

    let x = e.clientX - rect.left - currentDrag.offsetX;
    let y = e.clientY - rect.top - currentDrag.offsetY;


    currentDrag.sticker.style.left = `${x}px`;
    currentDrag.sticker.style.top = `${y}px`;
}

/**
 * Gestionnaire global de l'événement de mouvement de la souris
 * Met à jour la position du sticker en cours de glisser-déposer si actif
 */

document.addEventListener("mousemove", (e) => {
    if (currentDrag.isActive) {
        moveSticker(e);
    }
});

/**
 * Gestionnaire global de scrolling des stickers  
 * Permet de redimensionner les stickers en utilisant la molette de la souris
 */ 
document.addEventListener("wheel", (e) => {
    if (!currentDrag.isActive) return;
    e.preventDefault();
    if (e.deltaY < 0 && currentDrag.sticker.width < MAX_STICKER_SIZE) {
        SIZE *= 1.1;
    } else  if (currentDrag.sticker.width > MIN_STICKER_SIZE) {
        SIZE /= 1.1;
    }
    currentDrag.sticker.width = STICKER_SIZE * SIZE;
    currentDrag.sticker.height = STICKER_SIZE * SIZE;
});
 

/**
 * Gestionnaire global de l'événement de relâchement de la souris
 * Termine le processus de glisser-déposer du sticker en cours et l'ajoute au canevas
 */
document.addEventListener("mouseup", (e) => {
    if (!currentDrag.isActive) return;
    const containerRect = webcamPreview.getBoundingClientRect();
    const x = parseInt(currentDrag.sticker.style.left);
    const y = parseInt(currentDrag.sticker.style.top);

    const scaleX = canvas.width / containerRect.width;
    const scaleY = canvas.height / containerRect.height;

    const canvasX = x * scaleX;
    const canvasY = y * scaleY;
   const finalWidth = currentDrag.sticker.width * scaleX;
   const finalHeight = currentDrag.sticker.height * scaleY;

    const finalStickerImg  = new Image();
    finalStickerImg.src = currentDrag.src;

   finalStickerImg.onload = () => {
        if (activeCanvas) {
            stickers.push({
                img: finalStickerImg,
                x: canvasX,
                y: canvasY,
                width: finalWidth,
                height: finalHeight,
                isHovered: false
            });
            drawEverything();
        }
   };
   currentDrag.sticker.remove();
   currentDrag = {
       isActive: false,
       src: null,
       sticker: null,
       offsetX: 0,
       offsetY: 0
   };
   
});

/**
 * Gestionnaire de l'événement de mouvement de la souris sur le canevas
 * Met à jour l'état de survol des stickers et le curseur en conséquence
 */
canvas.addEventListener("mousemove", (e) => {
    if (currentDrag.isActive) return;
    const rect = canvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;

    const canvasX = x * scaleX;
    const canvasY = y * scaleY;

    let hoverDetected = false;

    for (let i = stickers.length - 1; i >= 0; i--) {
        const sticker = stickers[i];
        if (!hoverDetected &&
            canvasX >= sticker.x &&
            canvasX <= sticker.x + sticker.width &&
            canvasY >= sticker.y &&
            canvasY <= sticker.y + sticker.height
        ) {
            // sticker en rouge (hover effect)
            sticker.isHovered = true;
            hoverDetected = true;
        } else {
            sticker.isHovered = false;
        }
    }
    canvas.style.cursor = hoverDetected ? "pointer" : "default";
    drawEverything();
});

/**
 * Gestionnaire de l'événement de sortie du curseur du canevas
 * Réinitialise l'état de survol des stickers et le curseur
 */
canvas.addEventListener("mouseleave", () => {
    stickers.forEach(s => s.isHovered = false);
    canvas.style.cursor = "default";
    drawEverything();
});

/**
 * Gestionnaire de l'événement de double-clic sur le canevas
 * Supprime le sticker sur lequel l'utilisateur a double-cliqué
 */
canvas.addEventListener("dblclick", (e) => {
    const rect = canvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;

    const canvasX = x * scaleX;
    const canvasY = y * scaleY;

    for (let i = stickers.length - 1; i >= 0; i--) {
        const sticker = stickers[i];
        if (
            canvasX >= sticker.x &&
            canvasX <= sticker.x + sticker.width &&
            canvasY >= sticker.y &&
            canvasY <= sticker.y + sticker.height
        ) {
            stickers.splice(i, 1);
            drawEverything();
            break;
        }
    }
});

/**
 *  Gestionnaire de l'evenement click sur le canevas
 *  Permet de sélectionner un sticker pour le déplacer ou le modifier
 */
canvas.addEventListener("click", (e) => {
    const rect = canvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;

    const canvasX = x * scaleX;
    const canvasY = y * scaleY;

    let selectedSticker = null;
    for (let i = stickers.length - 1; i >= 0; i--) {
        const sticker = stickers[i];
        if (
            canvasX >= sticker.x &&
            canvasX <= sticker.x + sticker.width &&
            canvasY >= sticker.y &&
            canvasY <= sticker.y + sticker.height
        ) {
            selectedSticker = sticker;
            break;
        }
    }

    stickers.forEach(s => s.isSelected = false);
    if (selectedSticker) {
        selectedSticker.isSelected = true;
    }
    drawEverything();
});



/**
 * Dessine tous les stickers sur le canevas
 * Applique un effet de transparence aux stickers survolés
 */
function updateCaptureButtonState() {
   const captureBtn = document.getElementById("capture-btn");
   if (!captureBtn) return;
   captureBtn.disabled = !activeCanvas || stickers.length === 0;
}

function drawEverything() {
   if (!activeCanvas) return;
   ctx.clearRect(0, 0, canvas.width, canvas.height);
   if (backgroundImg) {
       drawBackgroundCover(backgroundImg, ctx);
   }
   stickers.forEach(sticker => {
       if (sticker.isHovered) {
           ctx.globalAlpha = 0.5;
       } else {
           ctx.globalAlpha = 1;
       }
       ctx.drawImage(sticker.img, sticker.x, sticker.y, sticker.width, sticker.height);
   });
   ctx.globalAlpha = 1;
   updateCaptureButtonState();
}

/**
 * Efface uniquement les stickers présents, sans supprimer le fond actif
 */
function eraseEverything() {
   if (!activeCanvas) return;
   stickers = [];
   ctx.clearRect(0, 0, canvas.width, canvas.height);
   if (backgroundImg) {
       drawBackgroundCover(backgroundImg, ctx);
   }
   updateCaptureButtonState();
}



/* -------------------------------------------------------
   PAGINATION DES STICKERS
   cette section gère la pagination des stickers
-------------------------------------------------------- */


/**
 * Met à jour l'état des boutons de pagination pour les filtres
 * @param {number} count - Nombre total de filtres disponibles
 */
function updatePaginationFilters(count) {
    const nextButton = document.getElementById("next-filters");
    const prevButton = document.getElementById("prev-filters");

    nextButton.disabled = offsetFilters + limitFilters >= count;
    prevButton.disabled = offsetFilters === 0;

    nextButton.onclick = () => {
        if (offsetFilters + limitFilters < count) {
            offsetFilters += limitFilters;
            loadFilters();
        }
    };

    prevButton.onclick = () => {
        if (offsetFilters - limitFilters >= 0) {
            offsetFilters -= limitFilters;
            loadFilters();
        }
    };
}

function updatePaginationGallery(count) {
    const nextButton = document.getElementById("next-pictures");
    const prevButton = document.getElementById("prev-pictures");

    nextButton.disabled = offsetPictures + limitPictures >= count;
    prevButton.disabled = offsetPictures === 0;

    nextButton.onclick = () => {
        if (offsetPictures + limitPictures < count) {
            offsetPictures += limitPictures;
            loadGallery();
        }
    };

    prevButton.onclick = () => {
        if (offsetPictures - limitPictures >= 0) {
            offsetPictures -= limitPictures;
            loadGallery();
        }
    };
}


/* -------------------------------------------------------
   ACTIVATION DE LA WEBCAM
   Cette section contient les fonctions et les gestionnaires d'événements pour activer la webcam de l'utilisateur 
   et afficher le flux vidéo sur le canevas.
-------------------------------------------------------- */

/**
 * Active la webcam de l'utilisateur et affiche le flux vidéo sur le canevas
 */
async function activateWebcam() {
   const video = document.getElementById("webcam");

   try {
       const stream = await navigator.mediaDevices.getUserMedia({ video: true });
       video.srcObject = stream;
       await video.play();
       resizeCanvasToDisplaySize();
       document.getElementById("webcam-params").style.display = "none";
       document.getElementById("upload-background-btn").style.opacity = "0";
       document.getElementById("upload-background-btn").disabled = true;
       backgroundImg = null;
       activeCanvas = true;
       updateCaptureButtonState();
   } catch (error) {
       console.error("Error accessing webcam:", error);
   }
}

/**
 * Remet l'éditeur dans son état initial et nettoie le fond actif.
 * Cela fonctionne pour le mode webcam et pour le mode image.
 */
function resetEditorState() {
   const video = document.getElementById("webcam");
   const stream = video && video.srcObject;
   if (stream) {
       stream.getTracks().forEach(track => track.stop());
       video.srcObject = null;
   }

   backgroundImg = null;
   stickers = [];
   ctx.clearRect(0, 0, canvas.width, canvas.height);
   activeCanvas = false;

   document.getElementById("webcam-params").style.display = "block";
   document.getElementById("upload-background-btn").style.opacity = "1";
   document.getElementById("upload-background-btn").disabled = false;
   document.getElementById("capture-btn").disabled = true;
   updateCaptureButtonState();
}

/**
 * Arrête la webcam de l'utilisateur et libère les ressources associées.
 * Si une image de fond est active, elle est aussi supprimée.
 */
async function stopWebcam() {
   try {
       resetEditorState();
   } catch (error) {
       console.error("Error resetting editor state:", error);
   }
}




/**
 * Gestionnaire de l'événement de clic sur le bouton d'activation de la webcam
 * Appelle la fonction activateWebcam pour démarrer le flux vidéo
 */
document.getElementById("activate-webcam-btn").addEventListener("click", activateWebcam);
document.getElementById("stop-webcam-btn").addEventListener("click", stopWebcam);




/*****************************************
 * GESTION UPLOAD IMAGE DE FOND POUR CANVAS
 ******************************************/

/**
 * 
 * @param {*} event 
 * @param {*} event L'événement de changement de fichier
 * @ Charge une image de fond pour le canevas
 */
async function handleUploadBackground(event) {
   const file = event.target.files[0];
   if (!file) return;
   if (!["image/png", "image/jpeg"].includes(file.type)) {
       console.error("Invalid file type. Only PNG and JPEG are allowed.");
       return;
   }
   resizeCanvasToDisplaySize();
   const reader = new FileReader();
   reader.onload = function(e) {
       const img = new Image();
       img.src = e.target.result;
       img.onload = function() {
           backgroundImg = img;
           activeCanvas = true;
           drawBackgroundCover(backgroundImg, ctx);
           updateCaptureButtonState();
       }
   };
   document.getElementById("webcam-params").style.display = "none";
   document.getElementById("upload-background-btn").disabled = true;
   reader.readAsDataURL(file);
}

/**
 * Efface uniquement les stickers présents sur le fond actif sans supprimer le mode image/webcam
 */
async function stopBackground() {
   try {
       eraseEverything();
       activeCanvas = Boolean(backgroundImg || document.getElementById("webcam").srcObject);
       document.getElementById("upload-background-btn").style.opacity = "1";
       document.getElementById("upload-background-btn").disabled = false;
       updateCaptureButtonState();
   } catch (error) {
       console.error("Error resetting stickers:", error);
   }
}

/**
 * Dessine l'image de fond en couvrant entièrement le canevas tout en conservant les proportions.
 * @param {Image} img L'image de fond à dessiner.
 */
function drawBackgroundCover(img, ctx) {
    const canvasRatio = canvas.width / canvas.height;
    const imgRatio = img.width / img.height;

    let drawWidth, drawHeight;
    if (imgRatio > canvasRatio) {
        drawWidth = canvas.width;
        drawHeight = canvas.width / imgRatio;
    } else {
        drawHeight = canvas.height;
        drawWidth = canvas.height * imgRatio;
    }
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(img, (canvas.width - drawWidth) / 2, (canvas.height - drawHeight) / 2, drawWidth, drawHeight);
}


/**
 * Événements pour la gestion de l'image de fond
 */

document.getElementById("upload-background-btn").addEventListener("change", handleUploadBackground);
document.getElementById("stop-background-btn").addEventListener("click", stopBackground);





/***********************************
 *  UPLOAD DE L'IMAGE SUR LE SERVEUR
 ***********************************/

/**
 * Upload l'image du canevas sur le serveur
 */
async function uploadImage(payload) {
  

    try {
        const response = await fetch("/saveCapturedImage", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrf_token
            },
            body: JSON.stringify({ imageData: payload })
        });
        const result = await response.json();
        if (result.success) {
            showToast("Image uploaded successfully", "success");
            loadGallery();
            return result.imagePath;
        } else {
            showToast("Failed to upload image", "error");
        }
    } catch (error) {
        console.error("Error uploading image:", error);
        showToast("Failed to upload image", "error");
    }
}

/**
 * renvoie les donnees de l'image finale (php s'occupe du montage)
 */

function getFinalImageData() {
    if (!activeCanvas) {
        throw new Error("No source image available");
    }
    if (!stickers || !Array.isArray(stickers)) {
        throw new Error("No stickers available");
    }

    // Créer un canvas temporaire avec le background rendu exactement comme affiché
    const exportCanvas = document.createElement("canvas");
    exportCanvas.width = canvas.width;
    exportCanvas.height = canvas.height;
    const exportCtx = exportCanvas.getContext("2d");

    if (backgroundImg) {
        // Reproduire le même rendu "cover" que drawBackgroundCover
        const canvasRatio = exportCanvas.width / exportCanvas.height;
        const imgRatio = backgroundImg.width / backgroundImg.height;
        let drawWidth, drawHeight;
        if (imgRatio > canvasRatio) {
            drawWidth = exportCanvas.width;
            drawHeight = exportCanvas.width / imgRatio;
        } else {
            drawHeight = exportCanvas.height;
            drawWidth = exportCanvas.height * imgRatio;
        }
        const offsetX = (exportCanvas.width - drawWidth) / 2;
        const offsetY = (exportCanvas.height - drawHeight) / 2;
        exportCtx.drawImage(backgroundImg, offsetX, offsetY, drawWidth, drawHeight);
    } else {
        // Webcam : capturer le frame courant de la vidéo
        const video = document.getElementById("webcam");
        exportCtx.drawImage(video, 0, 0, exportCanvas.width, exportCanvas.height);
    }

    const srcImg = exportCanvas.toDataURL("image/png");

    return {
        background: srcImg,
        width: canvas.width,
        height: canvas.height,
        stickers: stickers.map(sticker => ({
            src: sticker.img.src,
            x: sticker.x,
            y: sticker.y,
            width: sticker.width,
            height: sticker.height
        }))
    };
}

/**
 * Événement pour le bouton de capture
 */
document.getElementById("capture-btn").addEventListener("click", async () => {
    const payload = getFinalImageData();
    const imagePath = await uploadImage(payload);
    if (imagePath) {
        loadGallery();
    }
});



/**
 * creation de l'element d'alerte avant une action importante
 */

function createAlert(message, onConfirm) {
    const body = document.getElementById("body");
    if (body) {
        body.classList.add("overlay");
    }

    const alertContainer = document.createElement("div");
    alertContainer.className = "editor-alert";

    const messageText = document.createElement("div");
    messageText.className = "editor-alert-message";
    messageText.textContent = message;

    const listBtns = document.createElement("div");
    listBtns.className = "editor-alert-buttons";

    const acceptButton = document.createElement("button");
    acceptButton.className = "editor-alert-accept";
    acceptButton.type = "button";
    acceptButton.textContent = "Accept";

    const cancelButton = document.createElement("button");
    cancelButton.className = "editor-alert-cancel";
    cancelButton.type = "button";
    cancelButton.textContent = "Cancel";

    listBtns.appendChild(acceptButton);
    listBtns.appendChild(cancelButton);
    alertContainer.appendChild(messageText);
    alertContainer.appendChild(listBtns);
    document.body.appendChild(alertContainer);

    acceptButton.addEventListener("click", () => {
        document.body.removeChild(alertContainer);
        if (body) {
            body.classList.remove("overlay");
        }
        if (typeof onConfirm === "function") {
            onConfirm();
        }
    });

    cancelButton.addEventListener("click", () => {
        document.body.removeChild(alertContainer);
        if (body) {
            body.classList.remove("overlay");
        }
    });
}




