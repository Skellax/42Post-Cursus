// script for managing gallery settings and pagination

const gallerySettings = {
    currentPage: 1,
    totalPages: 1,
    limit: 8,
    offset: 0,
};

const svgLikeActived = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="crimson" class="bi bi-heart-fill" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
</svg>`

const svgLike = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
  <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.79 2.834 3.989 6.286 6.357 3.452-2.368 5.366-4.567 6.286-6.357.955-1.885.837-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z"/>
</svg>`;

const svgNext = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
</svg>`;

const svgPrev = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M15 8a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 0 1 .708.708L2.707 7.5H14.5a.5.5 0 0 1 .5.5z"/>
</svg>`;

function setIconWithCount(element, iconMarkup, count) {
    element.innerHTML = iconMarkup;
    element.appendChild(document.createTextNode(` ${Number(count) || 0}`));
}

const csrfMeta = document.querySelector('meta[name="csrf-token"]');
const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

async function loadGalleryPictures(limit, offset) {
    try {
        // On garde la page de référence côté front, car l'API renvoie un "page" incohérent
        gallerySettings.currentPage = Math.floor(offset / limit) + 1;

        const response = await fetch(`/getGalleryPictures&limit=${limit}&offset=${offset}`);
        if (!response.ok) {
            throw new Error('Failed to load gallery pictures');
        }

        const data = await response.json();
        const pictures = Array.isArray(data.pictures) ? data.pictures : [];

        displayGalleryPictures(pictures, Boolean(data.isConnected));
        if (pictures.length === 0) return;
        updatePagination(data.totalPages || 1, gallerySettings.currentPage);
    } catch (error) {
        console.error('Failed to load gallery pictures:', error);
    }
}

async function updateLikeStatus(pictureId) {
    try {
        const response = await fetch('/updateLikeStatus', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken,
            },
            body: JSON.stringify({ picture_id: pictureId}),
        });
        if (!response.ok) {
            throw new Error('Failed to update like status');
        }
        await response.json();
        gallerySettings.offset = (gallerySettings.currentPage - 1) * gallerySettings.limit;
        await loadGalleryPictures(gallerySettings.limit, gallerySettings.offset);
        showToast('Like status updated successfully', 'success');
    } catch (error) {
        showToast('Failed to update like status', 'error');
        console.error('Failed to update like status:', error);
    }
}

function displayGalleryPictures(pictures, isConnected) {
    const galleryContainer = document.getElementById('gallery');
    if (!galleryContainer) return;

    galleryContainer.innerHTML = '';

    if (pictures.length === 0) {
        galleryContainer.innerHTML = '<p class="gallery-empty">No pictures found.</p>';
        return;
    }

    pictures.forEach((picture) => {
        const itemCard = document.createElement('article');
        itemCard.className = 'gallery-card';

        const linkElement = document.createElement('a');
        linkElement.href = `/viewPicture?picture_id=${Number(picture.picture_id) || 0}`;
        linkElement.className = 'gallery-link';

        const mediaWrapper = document.createElement('div');
        mediaWrapper.className = 'gallery-media';

        const imgElement = document.createElement('img');
        imgElement.src = picture.file_path;
        imgElement.alt = 'Camagru picture';
        imgElement.className = 'gallery-image';

        const overlayElement = document.createElement('div');
        overlayElement.className = 'gallery-overlay';

        const textElement = document.createElement('h2');
        textElement.textContent = 'View Picture';
        textElement.className = 'gallery-overlay-title';

        overlayElement.appendChild(textElement);

        mediaWrapper.appendChild(imgElement);
        mediaWrapper.appendChild(overlayElement);

        mediaWrapper.addEventListener('mouseenter', () => {
            overlayElement.style.opacity = '1';
        });

        mediaWrapper.addEventListener('mouseleave', () => {
            overlayElement.style.opacity = '0';
        });

        linkElement.appendChild(mediaWrapper);
        itemCard.appendChild(linkElement);

        const cardBody = document.createElement('div');
        cardBody.className = 'gallery-card-body';

        if (isConnected) {
            const likeButton = document.createElement('button');
            setIconWithCount(
                likeButton,
                picture.is_liked ? svgLikeActived : svgLike,
                picture.total_likes
            );
            likeButton.className = 'gallery-action-btn' + (picture.is_liked ? ' is-active' : '');
            likeButton.addEventListener('click', async () => {
                await updateLikeStatus(picture.picture_id);
            });
            cardBody.appendChild(likeButton);
        } else {
            const likeDiv = document.createElement('div');
            setIconWithCount(likeDiv, svgLike, picture.total_likes);
            likeDiv.className = 'gallery-meta-pill gallery-meta-pill--likes';
            cardBody.appendChild(likeDiv);
        }

        const commentDiv = document.createElement('div');
        commentDiv.textContent = `💬 ${Number(picture.total_comments) || 0}`;
        commentDiv.className = 'gallery-meta-pill gallery-meta-pill--comments';
        cardBody.appendChild(commentDiv);

        itemCard.appendChild(cardBody);
        galleryContainer.appendChild(itemCard);
    });
}

function updatePagination(totalPagesRaw, currentPageRaw) {
    const paginationContainer = document.getElementById('pagination');
    if (!paginationContainer) return;

    paginationContainer.innerHTML = '';

    const totalPages = Math.max(1, Number(totalPagesRaw || 1));
    const currentPage = Math.min(Math.max(1, Number(currentPageRaw || 1)), totalPages);

    gallerySettings.currentPage = currentPage;
    gallerySettings.totalPages = totalPages;

    const prevPage = document.createElement('button');
    prevPage.type = 'button';
    prevPage.innerHTML = svgPrev;
    prevPage.id = 'prevPage';
    prevPage.className = 'gallery-page-btn gallery-page-btn--nav';
    prevPage.disabled = currentPage <= 1;
    paginationContainer.appendChild(prevPage);

    for (let i = 1; i <= totalPages; i++) {
        const pageButton = document.createElement('button');
        pageButton.type = 'button';
        pageButton.textContent = String(i);
        pageButton.className = 'gallery-page-btn' + (i === currentPage ? ' is-active' : '');
        pageButton.dataset.page = String(i);
        paginationContainer.appendChild(pageButton);
    }

    const nextPage = document.createElement('button');
    nextPage.type = 'button';
    nextPage.innerHTML = svgNext;
    nextPage.id = 'nextPage';
    nextPage.className = 'gallery-page-btn gallery-page-btn--nav';
    nextPage.disabled = currentPage >= totalPages;
    paginationContainer.appendChild(nextPage);
}

function handlePaginationClick(event) {
    const button = event.target.closest('button');
    if (!button) return;

    if (button.dataset.page) {
        window.scrollTo(0, 0);
        gallerySettings.currentPage = Number(button.dataset.page);
    } else if (button.id === 'prevPage') {
        window.scrollTo(0, 0);
        gallerySettings.currentPage = Math.max(1, gallerySettings.currentPage - 1);
    } else if (button.id === 'nextPage') {
        window.scrollTo(0, 0);
        gallerySettings.currentPage = Math.min(gallerySettings.totalPages, gallerySettings.currentPage + 1);
    } else {
        return;
    }

    gallerySettings.offset = (gallerySettings.currentPage - 1) * gallerySettings.limit;
    loadGalleryPictures(gallerySettings.limit, gallerySettings.offset);
}

document.addEventListener('DOMContentLoaded', () => {
    const paginationContainer = document.getElementById('pagination');
    if (paginationContainer) {
        paginationContainer.addEventListener('click', handlePaginationClick);
    }

    loadGalleryPictures(gallerySettings.limit, gallerySettings.offset);
});
