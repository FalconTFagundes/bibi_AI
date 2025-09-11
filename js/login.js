document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const buttonText = document.getElementById('buttonText');
    const speechBubble = document.querySelector('.bibi-speech');
    const passwordInput = document.querySelector('input[name="senha"]');
    const passwordToggle = document.getElementById('passwordToggle');

    const originalText = 'Olá! Sou a BIBI 👋 Pronta para ajudar!';

    if (!loginForm) return;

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

    // Submissão do formulário via AJAX com SweetAlert de carregamento
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();

        if (speechBubble) speechBubble.textContent = 'Verificando suas credenciais... 🔍';
        loginButton.disabled = true;
        loadingSpinner.style.display = 'inline-block';
        buttonText.textContent = 'Entrando...';

        Swal.fire({
            title: 'Processando login...',
            html: 'Aguarde enquanto verificamos suas informações.',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading(),
            timer: 600, // duração do carregamento: 600ms
            timerProgressBar: true
        });

        setTimeout(() => {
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
                    // SweetAlert de sucesso automático
                    Swal.fire({
                        icon: 'success',
                        title: 'Login realizado!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1600,
                        timerProgressBar: true,
                        didClose: () => {
                            window.location.href = 'home.php';
                        }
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
        }, 600); // tempo de espera antes da requisição
    });
});
