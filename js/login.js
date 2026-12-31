const form = document.querySelector('.login');
const usuario = document.getElementById('usuario');
const password = document.getElementById('password');
const ver = document.getElementById('ver');
const error = document.getElementById('error');

ver.addEventListener('click', () => {
    const oculto = password.type === 'password';
    password.type = oculto ? 'text' : 'password';
    ver.textContent = oculto ? 'Ocultar' : 'Mostrar';
    ver.setAttribute('aria-pressed', oculto);
});

// Validación rápida; PHP vuelve a validar en el servidor
form.addEventListener('submit', (e) => {
    if (!usuario.value.trim() || !password.value) {
        e.preventDefault();
        error.textContent = 'Escribe tu usuario y contraseña.';
        (usuario.value.trim() ? password : usuario).focus();
    }
});
