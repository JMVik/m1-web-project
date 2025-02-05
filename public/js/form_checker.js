document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-validation').forEach(form => {
        const inputs = form.querySelectorAll('input[required]');
        const submitButton = form.querySelector('button[type="submit"]');

        function validateForm() {
            const isValid = Array.from(inputs).every(input => input.value.trim() !== '');
            submitButton.disabled = !isValid;
        }

        inputs.forEach(input => input.addEventListener('input', validateForm));
    });
});