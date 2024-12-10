/* global $ */

$(document).ready(function() {
    $('#addTodoForm').on('submit', function(e) {
        e.preventDefault();

        const formData = {};
        $(this).serializeArray().forEach(item => {
            formData[item.name] = item.value;
        });
        console.log('i');
        $.ajax({
            url: '/api/addTodo',
            method: 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json'
        })
            .done(function(todo) {
                // Ajouter la nouvelle carte
                const card = `
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">${todo.title}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">
                                ${todo.assigned_email ? 'Assigné à: ' + todo.assigned_email : 'Non assigné'}
                            </h6>
                            <p class="card-text">${todo.description}</p>
                            ${todo.due_date ?
                    `<p class="card-text"><small class="text-muted">Échéance: ${todo.due_date}</small></p>`
                    : ''
                }
                        </div>
                    </div>
                </div>
            `;

                $('.row.mt-4').prepend(card);

                // Fermer le modal et réinitialiser le formulaire
                $('#addTodoModal').modal('hide');
                $('#addTodoForm')[0].reset();
            })
            .fail(function(error) {
                alert('Erreur lors de la création de la tâche');
                console.error(error);
            });
    });
});