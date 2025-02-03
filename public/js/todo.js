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
                const todoList = $('#todos-list');
                const todoHtml = `
                    <div class="col-12 col-sm-6 col-lg-4">
                        <a href="/todos/${todo.id}" class="text-decoration-none">
                            <div class="card h-100 hover-shadow">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title text-truncate mb-0">${todo.title}</h5>
                                        ${getDueDateBadge(todo.due_date)}
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-secondary">
                                            ${getAssignedBadge(todo.assigned_email)}
                                        </span>
                                    </div>
                                    
                                    <p class="card-text text-truncate-2 text-body">
                                        ${todo.description}
                                    </p>
                                    
                                    <div class="d-flex justify-content-between align-items-center text-muted small">
                                        <span class="">
                                            Créé le ${new Date(todo.created_at).toLocaleDateString('fr-FR')}
                                        </span>
                                    </div>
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

function getDueDateBadge(dueDate) {
    if (!dueDate) {
        return `
            <span class="badge bg-secondary text-white ms-2">
                <i class="bi bi-clock"></i>
                Pas d'échéance
            </span>
        `;
    }

    const today = new Date().toISOString().split('T')[0];
    const dueDateFormatted = new Date(dueDate).toISOString().split('T')[0];
    const badgeClass = dueDateFormatted < today ? 'bg-danger text-white' : 'bg-info text-dark';

    return `
        <span class="badge ${badgeClass} ms-2">
            <i class="bi bi-clock"></i>
            ${new Date(dueDate).toLocaleDateString('fr-FR')}
        </span>
    `;
}

function getAssignedBadge(assignedEmail) {
    if (!assignedEmail) {
        return '<i class="bi bi-person"></i> Non assigné';
    }
    return `<i class="bi bi-person-fill"></i> ${assignedEmail}`;
}
