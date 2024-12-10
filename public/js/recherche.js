document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const searchButton = document.getElementById('searchButton');
    const resetButton = document.getElementById('resetButton');
    
    function showLoading(button, otherButton) {
        const normalState = button.querySelector('.normal-state');
        const loadingState = button.querySelector('.loading-state');
        button.disabled = true;
        otherButton.disabled = true;
        normalState.classList.add('d-none');
        loadingState.classList.remove('d-none');
    }

    searchForm.addEventListener('submit', function(e) {
        showLoading(searchButton, resetButton);
    });

    resetButton.addEventListener('click', function() {
        showLoading(resetButton, searchButton);
        window.location.href = window.location.pathname;
    });
});