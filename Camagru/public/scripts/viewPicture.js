// script pour la vue de l'image

const pictureId = new URLSearchParams(window.location.search).get('picture_id');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const svgLikeActived = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="crimson" class="bi bi-heart-fill" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
</svg>`;

const svgLike = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
  <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.79 2.834 3.989 6.286 6.357 3.452-2.368 5.366-4.567 6.286-6.357.955-1.885.837-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z"/>
</svg>`;

function setIconWithCount(element, iconMarkup, count) {
    element.innerHTML = iconMarkup;
    element.appendChild(document.createTextNode(` ${Number(count) || 0}`));
}

async function loadPicture(id) {
    if (!pictureId) {
        return;
    }

    try {
        const response = await fetch(`/getPictureById&picture_id=${id}`);
        const data = await response.json();

        if (data.error) {
            console.error(data.message);
            showToast('Failed to load picture', 'error');
            return;
        }

        const pictureInfo = document.getElementById('picture-info');
        const picture = data.picture;
        if (!pictureInfo) {
            return;
        }

        pictureInfo.textContent = '';

        const imageCard = document.createElement('div');
        imageCard.className = 'viewpicture-image-card';

        const image = document.createElement('img');
        image.className = 'viewpicture-image';
        image.alt = 'Picture';
        image.src = picture.file_path;
        imageCard.appendChild(image);

        const metaRow = document.createElement('div');
        metaRow.className = 'viewpicture-meta-row';

        const date = document.createElement('span');
        date.className = 'viewpicture-date';
        date.textContent = `Created by ${picture.username ?? 'Unknown'} at ${new Date(picture.created_at).toLocaleString()}`;
        metaRow.appendChild(date);

        if (!data.isConnected) {
            const likePill = document.createElement('span');
            likePill.className = 'viewpicture-like-pill';
            setIconWithCount(likePill, svgLike, picture.total_likes);
            metaRow.appendChild(likePill);
        }

        pictureInfo.appendChild(imageCard);
        pictureInfo.appendChild(metaRow);

        if (data.isConnected) {
            const likeButton = document.createElement('button');
            setIconWithCount(
                likeButton,
                picture.is_liked ? svgLikeActived : svgLike,
                picture.total_likes
            );
            likeButton.className = 'viewpicture-like-btn' + (picture.is_liked ? ' is-active' : '');
            likeButton.addEventListener('click', async () => {
                await updateLikeStatus(picture.picture_id, picture.user_id);
            });
            pictureInfo.appendChild(likeButton);
        }
    } catch (error) {
        console.error('Error fetching picture:', error);
        showToast('Failed to load picture', 'error');
    }
}

async function updateLikeStatus(pictureId, userId) {
    try {
        const response = await fetch('/updateLikeStatus', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken,
            },
            body: JSON.stringify({ picture_id: pictureId, user_id: userId }),
        });
        if (!response.ok) {
            throw new Error('Failed to update like status');
        }
        await response.json();
        showToast('Like status updated successfully', 'success');
        await loadPicture(pictureId);
    } catch (error) {
        showToast('Failed to update like status', 'error');
        console.error('Failed to update like status:', error);
    }
}

async function loadComments(pictureId) {
    try {
        if (!pictureId) {
            return;
        }

        const response = await fetch(`/getComments&picture_id=${pictureId}`);
        const data = await response.json();

        if (data.error) {
            console.error('Error fetching comments:', data.error);
            showToast('Failed to load comments', 'error');
            return;
        }

        const commentsContainer = document.getElementById('comments');
        if (!commentsContainer) return;

        commentsContainer.innerHTML = '';
        const comments = Array.isArray(data.comments) ? data.comments : [];

        if (comments.length === 0) {
            commentsContainer.innerHTML = '<p class="viewpicture-empty-state">No comments yet. Be the first to react.</p>';
            return;
        }

        comments.forEach(comment => {
            const commentElement = document.createElement('article');
            commentElement.className = 'viewpicture-comment';

            const header = document.createElement('div');
            header.className = 'viewpicture-comment-header';

            const author = document.createElement('strong');
            author.textContent = comment.username ?? 'Unknown';

            const date = document.createElement('span');
            date.textContent = new Date(comment.created_at).toLocaleString();

            const content = document.createElement('p');
            content.textContent = comment.content ?? '';

            header.appendChild(author);
            header.appendChild(date);
            commentElement.appendChild(header);
            commentElement.appendChild(content);
            commentsContainer.appendChild(commentElement);
        });
    } catch (error) {
        showToast('Failed to load comments', 'error');
        console.error('Failed to load comments:', error);
    }
}

async function addComment(id, text) {
    try {
        const response = await fetch('/addComment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken,
            },
            body: JSON.stringify({ picture_id: id, comment: text }),
        });
        if (!response.ok) {
            throw new Error('Failed to add comment');
        }
        await response.json();
        showToast('Comment added successfully', 'success');
        await loadComments(id);
        updateCommentCounter(0);
    } catch (error) {
        showToast('Failed to add comment', 'error');
        console.error('Failed to add comment:', error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadPicture(pictureId);
    loadComments(pictureId);

    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const commentInput = document.getElementById('comment');
            if (!commentInput) return;
            const commentText = commentInput.value.trim();
            if (commentText) {
                await addComment(pictureId, commentText);
                commentInput.value = '';
            }
        });
    }
});


function updateCommentCounter(currentCount) {
    const counter = document.getElementById('counter');
    const submitButton = document.getElementById('submit-comment');
    if (counter) {
        counter.textContent = `${currentCount}/100`;
    } if (currentCount > 100 || currentCount < 1) {
        counter.classList.add('counter-exceeded');
        if (submitButton) submitButton.classList.add('disabled');
    } else {
        counter.classList.remove('counter-exceeded');
        if (submitButton) submitButton.classList.remove('disabled');
    }
}

document.getElementById('comment').addEventListener('input', (event) => {
    const currentCount = event.target.value.length;
    updateCommentCounter(currentCount);
});