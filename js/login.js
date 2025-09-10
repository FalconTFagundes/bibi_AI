// login.js
document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const buttonText = document.getElementById('buttonText');
    const bibiContainer = document.querySelector('.bibi-container');
    const speechBubble = document.querySelector('.bibi-speech-bubble');
    const passwordInput = document.querySelector('input[name="senha"]');
    const passwordToggle = document.getElementById('passwordToggle');

    const originalText = 'Olá! Sou a BIBI, sua assistente virtual. Pronto para entrar? 👋';

    if (!loginForm) return; // previne erros se o form não existir

    // Toggle visibilidade da senha
    passwordToggle.addEventListener('click', () => {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordToggle.className = 'fas fa-eye-slash password-toggle';
        } else {
            passwordInput.type = 'password';
            passwordToggle.className = 'fas fa-eye password-toggle';
        }
    });

    // Animação dos inputs
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach((input, index) => {
        input.addEventListener('focus', () => {
            if (bibiContainer) bibiContainer.style.transform = 'scale(1.05)';
            if (speechBubble) {
                if (index === 0) speechBubble.textContent = 'Digite seu código de usuário 📝';
                if (index === 1) speechBubble.textContent = 'Agora sua senha secreta 🔐';
            }
        });

        input.addEventListener('blur', () => {
            setTimeout(() => {
                if (speechBubble) speechBubble.textContent = originalText;
                if (bibiContainer) bibiContainer.style.transform = 'scale(1)';
            }, 1000);
        });
    });

    // Submissão do formulário via AJAX
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault(); // impede o submit normal

        if (speechBubble) speechBubble.textContent = 'Verificando suas credenciais... 🔍';
        loginButton.disabled = true;
        loadingSpinner.style.display = 'inline-block';
        buttonText.textContent = 'Entrando...';

        const formData = new FormData(loginForm);

        fetch('login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            loadingSpinner.style.display = 'none';
            buttonText.textContent = 'Entrar';
            loginButton.disabled = false;

            if (speechBubble) speechBubble.textContent = originalText;

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Login realizado!',
                    text: data.message,
                    confirmButtonColor: '#3b82f6'
                }).then(() => {
                    window.location.href = 'home.php';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: data.message,
                    confirmButtonColor: '#3b82f6'
                });
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            Swal.fire({
                icon: 'error',
                title: 'Erro!',
                text: 'Ocorreu um problema ao tentar logar.',
                confirmButtonColor: '#3b82f6'
            });
            loadingSpinner.style.display = 'none';
            buttonText.textContent = 'Entrar';
            loginButton.disabled = false;
        });
    });

    // Parallax suave da BIBI
    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        const moveX = (mouseX - 0.5) * 15;
        const moveY = (mouseY - 0.5) * 10;
        if (bibiContainer) bibiContainer.style.transform = `translateX(${moveX}px) translateY(${moveY}px) scale(1)`;
    });
});
