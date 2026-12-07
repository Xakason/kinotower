document.querySelectorAll('.password-toggle').forEach(button => {
button.addEventListener('click', () => {
const input = document.getElementById(button.getAttribute('aria-controls'));
const visible = input.type === 'password';
input.type = visible ? 'text' : 'password';
button.textContent = visible ? 'Скрыть' : 'Показать';
button.setAttribute('aria-label', visible ? 'Скрыть пароль' : 'Показать пароль');
});
});
