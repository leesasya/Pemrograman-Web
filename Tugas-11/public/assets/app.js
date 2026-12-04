const toggle = document.querySelector('.password-toggle');
if (toggle) {
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        const input = document.querySelector('#password');
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(visible));
        toggle.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
    });
}
