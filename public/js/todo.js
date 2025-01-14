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
            url: '/api/todos',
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
                                    ${todo.due_date ? `
                                        <p class="card-text">
                                            <small class="text-muted">Échéance: ${new Date(todo.due_date).toLocaleString('fr-FR')}</small>
                                        </p>
                                    ` : ''}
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
                resetModalButtons();
            },
            error: function(xhr, status, error) {
                console.error('Erreur lors de l\'ajout de la tâche:', error);
                resetModalButtons();
            }
        });
    });
});