function showForm(formId) {
    document.querySelectorAll(".container").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}

// Show correct form based on URL hash (e.g. form.php#login or form.php#register)
document.addEventListener('DOMContentLoaded', function() {
    const hash = window.location.hash.replace('#', '').toLowerCase();
    if (hash === 'login') {
        showForm('login-form');
        // Hide the entire register section when arriving via the navbar login link
        const regSection = document.getElementById('register-form');
        if (regSection) regSection.style.display = 'none';
        // Hide the "Don't have An Account" link inside login form
        const loginAccount = document.querySelector('#login-form .account');
        if (loginAccount) loginAccount.style.display = 'none';
    } else if (hash === 'register') {
        // Restore register section and show it
        const regSection = document.getElementById('register-form');
        if (regSection) regSection.style.display = '';
        showForm('register-form');
    }
});