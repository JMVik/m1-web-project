document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.querySelector('#addCommentModal form');
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('addCommentModal'));
    const submitBtn = document.querySelector('#submitCommentBtn');
    const cancelBtn = document.querySelector('#cancelCommentBtn');
    const commentsContainer = document.querySelector('#comments-container');

    const todoId = window.location.pathname.split('/').pop();

    commentForm.addEventListener('submit', function(e) {
        e.preventDefault();

        submitBtn.disabled = true;
        cancelBtn.disabled = true;
        submitBtn.querySelector('.spinner-border').classList.remove('d-none');
        submitBtn.querySelector('.btn-text').textContent = 'Ajout en cours...';

        const formData = new FormData(commentForm);
        const formDataObject = {};
        formData.forEach((value, key) => {
            formDataObject[key] = value;
        });

        $.ajax({
            url: `/api/todos/${todoId}/comments`,
            method: 'POST',
            data: formDataObject,
            success: function(comment) {
                console.log('Réponse reçue:', comment);
                const commentHtml = `
                    <div class="card mb-3">
                        <div class="card-body">
                            <p class="card-text">${comment.comment}</p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">Par ${comment.creator_email}</small>
                                <small class="text-muted">${new Date(comment.created_at).toLocaleString('fr-FR')}</small>
                            </div>
                        </div>
                    </div>
                `;

                // Supprimer le message "Aucun commentaire" s'il existe
                const noCommentsAlert = commentsContainer.querySelector('.alert-info');
                if (noCommentsAlert) {
                    noCommentsAlert.remove();
                }

                // Ajouter le nouveau commentaire au début de la liste
                commentsContainer.insertAdjacentHTML('afterbegin', commentHtml);

                // Réinitialiser le formulaire et fermer la modal
                commentForm.reset();
                modal.hide();
            },
            error: function(xhr, status, error) {
                alert('Une erreur est survenue lors de l\'ajout du commentaire.');
            },
            complete: function() {
                submitBtn.disabled = false;
                cancelBtn.disabled = false;
                submitBtn.querySelector('.spinner-border').classList.add('d-none');
                submitBtn.querySelector('.btn-text').textContent = 'Ajouter';
            }
        });
    });
});