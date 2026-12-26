document.querySelectorAll('[data-toggle-password]').forEach(button => {
    button.addEventListener('click', () => {
        const field = document.getElementById(button.dataset.togglePassword);
        const show = field.type === 'password';
        field.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.querySelector('span').textContent = show ? 'visibility_off' : 'visibility';
    });
});

const strength = document.querySelector('#strength');
if (strength) {
    document.querySelector('#password').addEventListener('input', event => {
        const password = event.target.value;
        strength.value = [password.length >= 8, /[a-z]/.test(password) && /[A-Z]/.test(password), /\d/.test(password), /[^\w\s]/.test(password)].filter(Boolean).length;
    });
}

const verification = document.querySelector('[data-verification-code]');
if (verification) {
    const input = verification.querySelector('input');
    const digits = verification.querySelector('.verification-digits');
    const displayCode = () => {
        Array.from(digits.children).forEach((cell, index) => {
            cell.textContent = input.value[index] || '';
            cell.classList.toggle('current-digit', index === Math.min(input.selectionStart, 5));
        });
    };
    digits.hidden = false;
    verification.classList.add('segmented-code');
    for (const event of ['input', 'select', 'click', 'keyup', 'focus']) {
        input.addEventListener(event, displayCode);
    }
    displayCode();
}
