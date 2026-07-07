function toggleMenu() {
    const menu = document.querySelector('.nav-menu');
    menu.classList.toggle('open');
}

function toggleSpecializations() {
    const role = document.getElementById('role').value;
    const fieldset = document.getElementById('specializations-fieldset');
    fieldset.style.display = role === 'trainer' ? 'block' : 'none';
    if (role !== 'trainer') {
        fieldset.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
    }
}

setTimeout(function() {
    const messages = document.querySelector('.messages');
    if (messages) {
        messages.style.opacity = '0';
        setTimeout(function() { messages.style.display = 'none'; }, 500);
    }
}, 2000);
