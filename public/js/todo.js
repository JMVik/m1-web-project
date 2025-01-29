document.addEventListener('DOMContentLoaded', function() {
    const todoForm = document.querySelector('#addTodoModal form');
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('addTodoModal'));
    const submitBtn = document.querySelector('#submitBtn');
    const cancelBtn = document.querySelector('#cancelBtn');

    function resetModalButtons() {
        submitBtn.disabled = false;
        cancelBtn.disabled = false;
        submitBtn.querySelector('.spinner-border').classList.add('d-none');
        submitBtn.querySelector('.btn-text').textContent = 'Créer';
    }

    todoForm.addEventListener('submit', function(e) {
        e.preventDefault();

        submitBtn.disabled = true;
        cancelBtn.disabled = true;
        submitBtn.querySelector('.spinner-border').classList.remove('d-none');
        submitBtn.querySelector('.btn-text').textContent = 'Création en cours...';
        
        const formData = new FormData(todoForm);
        const formDataObject = {};
        formData.forEach((value, key) => {
            formDataObject[key] = value;
        });

        $.ajax({
            url: '/web/todos',
            method: 'POST',
            data: formDataObject,
            success: function(todo) {
                const todoList = $('.row.mt-4');
                const todoHtml = `
                    <div class="col-md-4 mb-4">
                        <a href="/todos/${todo.id}" class="text-decoration-none">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">${todo.title}</h5>
                                    <h6 class="card-subtitle mb-2 text-muted">
                                        ${todo.assigned_email ? 'Assigné à: ' + todo.assigned_email : 'Non assigné'}
                                    </h6>
                                    <p class="card-text">${todo.description}</p>
                                    <p class="card-text">
                                        <small class="text-muted">Échéance: ${ todo.due_date ? new Date(todo.due_date).toLocaleString('fr-FR', {
                                            year: 'numeric',
                                            month: '2-digit',
                                            day: '2-digit',
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            hour12: false
                                        }) : 'Aucune' }
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                `;
                
                // Si pas de tâches, supprimer le message "Aucune tâche"
                const noTodosAlert = $('.alert.alert-info');
                if (noTodosAlert.length) {
                    noTodosAlert.remove();
                }
                
                todoList.append(todoHtml);
                todoForm.reset();
                modal.hide();

                const toastContainer = document.querySelector('.toast-container');
                const toastHtml = `
                    <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
                        <div class="toast-header bg-success text-white">
                            <strong class="me-auto">Succès</strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">La tâche a bien été ajoutée.</div>
                    </div>
                `;
                toastContainer.innerHTML = toastHtml;
                const toastElement = toastContainer.querySelector('.toast');
                const toast = new bootstrap.Toast(toastElement);
                toast.show();

                resetModalButtons();
            },
            error: function(xhr, status, error) {
                console.error('Erreur lors de l\'ajout de la tâche:', error);

                const toastContainer = document.querySelector('.toast-container');
                const toastHtml = `
                    <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
                        <div class="toast-header text-bg-danger">
                            <strong class="me-auto">Erreur</strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">${xhr.responseJSON.error || 'Une erreur est survenue'}</div>
                    </div>
                `;
                toastContainer.innerHTML = toastHtml;
                const toastElement = toastContainer.querySelector('.toast');
                const toast = new bootstrap.Toast(toastElement);
                toast.show();

                resetModalButtons();
            }
        });
    });
});