<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BigCard - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-blue: #1e3a8a;
            --secondary-blue: #3b82f6;
            --accent-blue: #60a5fa;
            --light-blue: #dbeafe;
            --dark-bg: #0a0e1a;
            --darker-bg: #030712;
            --card-bg: #1a1f2e;
            --glass-bg: rgba(26, 31, 46, 0.8);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: #334155;
            --gradient-primary: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #60a5fa 100%);
            --gradient-secondary: linear-gradient(135deg, #0c4a6e 0%, #0369a1 100%);
            --gradient-card: linear-gradient(145deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.9) 100%);
            --gradient-bg: radial-gradient(ellipse at top, #1e293b 0%, #0f172a 50%, #020617 100%);
            --neon-glow: 0 0 20px rgba(59, 130, 246, 0.3);
            --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.3);
            --shadow-xl: 0 30px 60px rgba(0, 0, 0, 0.4);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            background: var(--darker-bg);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Background animado mais visível e moderno */
        .animated-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: var(--gradient-bg);
            overflow: hidden;
        }

        .animated-background::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.25) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(96, 165, 250, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 60% 20%, rgba(30, 58, 138, 0.18) 0%, transparent 50%);
            animation: backgroundFloat 15s ease-in-out infinite;
        }

        .animated-background::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                linear-gradient(45deg, transparent 40%, rgba(59, 130, 246, 0.03) 50%, transparent 60%),
                linear-gradient(-45deg, transparent 40%, rgba(96, 165, 250, 0.02) 50%, transparent 60%);
            animation: wavesMove 20s linear infinite;
        }

        @keyframes backgroundFloat {
            0%, 100% {
                opacity: 0.8;
                transform: scale(1) rotate(0deg);
            }
            33% {
                opacity: 1;
                transform: scale(1.1) rotate(2deg);
            }
            66% {
                opacity: 0.9;
                transform: scale(0.9) rotate(-2deg);
            }
        }

        @keyframes wavesMove {
            0% {
                transform: translateX(-50%) translateY(-50%) rotate(0deg);
            }
            100% {
                transform: translateX(-50%) translateY(-50%) rotate(360deg);
            }
        }

        /* Partículas flutuantes mais dinâmicas */
        .floating-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.4), rgba(96, 165, 250, 0.2));
            border-radius: 50%;
            filter: blur(1px);
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
        }

        .particle:nth-child(1) {
            width: 6px;
            height: 6px;
            left: 10%;
            animation: floatVisible1 18s infinite linear;
        }

        .particle:nth-child(2) {
            width: 8px;
            height: 8px;
            left: 25%;
            animation: floatVisible2 22s infinite linear;
        }

        .particle:nth-child(3) {
            width: 4px;
            height: 4px;
            left: 45%;
            animation: floatVisible3 16s infinite linear;
        }

        .particle:nth-child(4) {
            width: 10px;
            height: 10px;
            left: 65%;
            animation: floatVisible1 24s infinite linear;
        }

        .particle:nth-child(5) {
            width: 12px;
            height: 12px;
            left: 80%;
            animation: floatVisible2 20s infinite linear;
        }

        .particle:nth-child(6) {
            width: 5px;
            height: 5px;
            left: 15%;
            animation: floatVisible3 26s infinite linear;
        }

        .particle:nth-child(7) {
            width: 7px;
            height: 7px;
            left: 55%;
            animation: floatVisible1 19s infinite linear;
        }

        .particle:nth-child(8) {
            width: 9px;
            height: 9px;
            left: 75%;
            animation: floatVisible2 23s infinite linear;
        }

        @keyframes floatVisible1 {
            0% {
                transform: translateY(100vh) translateX(0) scale(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                transform: translateY(90vh) translateX(30px) scale(1) rotate(45deg);
                opacity: 1;
            }
            90% {
                transform: translateY(10vh) translateX(-30px) scale(1) rotate(315deg);
                opacity: 1;
            }
            100% {
                transform: translateY(-10vh) translateX(0) scale(0) rotate(360deg);
                opacity: 0;
            }
        }

        @keyframes floatVisible2 {
            0% {
                transform: translateY(100vh) translateX(0) scale(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                transform: translateY(90vh) translateX(-40px) scale(1) rotate(90deg);
                opacity: 1;
            }
            50% {
                transform: translateY(50vh) translateX(20px) scale(1.2) rotate(180deg);
                opacity: 1;
            }
            90% {
                transform: translateY(10vh) translateX(40px) scale(1) rotate(270deg);
                opacity: 1;
            }
            100% {
                transform: translateY(-10vh) translateX(0) scale(0) rotate(360deg);
                opacity: 0;
            }
        }

        @keyframes floatVisible3 {
            0% {
                transform: translateY(100vh) translateX(0) scale(0);
                opacity: 0;
            }
            15% {
                transform: translateY(85vh) translateX(50px) scale(1);
                opacity: 1;
            }
            50% {
                transform: translateY(50vh) translateX(-25px) scale(1.1);
                opacity: 1;
            }
            85% {
                transform: translateY(15vh) translateX(-50px) scale(1);
                opacity: 1;
            }
            100% {
                transform: translateY(-10vh) translateX(0) scale(0);
                opacity: 0;
            }
        }

        /* Container principal moderno */
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            padding: 20px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 80px;
            max-width: 900px;
            width: 100%;
            align-items: center;
        }

        /* Seção da esquerda - Informações e BIBI */
        .info-section {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .brand-header {
            text-align: left;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            box-shadow: var(--neon-glow);
            overflow: hidden;
            margin: 0 auto 24px auto
        }

        .brand-logo::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            animation: logoShimmer 4s ease-in-out infinite;
        }

        @keyframes logoShimmer {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .brand-logo img {
            width: 60px;
            height: auto;
            z-index: 1;

        }

        .brand-title {
            font-size: 48px;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 16px;
            letter-spacing: -2px;
        }

        .brand-subtitle {
            font-size: 20px;
            color: var(--text-secondary);
            line-height: 1.6;
            font-weight: 400;
        }

        /* BIBI moderna */
        .bibi-section {
            position: relative;
            align-self: flex-start;
            margin-left: 12rem;
        }

        .bibi-container {
            position: relative;
            width: 200px;
            height: 280px;
            margin: 0 auto;
        }

        .bibi-avatar {
            margin-top: 10%;
            width: 100%;
            height: 100%;
            border-radius: 24px;
            background: var(--gradient-primary);
            padding: 4px;
            box-shadow: var(--neon-glow), var(--shadow-lg);
            position: relative;
            overflow: hidden;
            animation: bibiPulse 4s ease-in-out infinite;
            transition: all 0.4s ease;
        }

        .bibi-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 0 40px rgba(59, 130, 246, 0.5), var(--shadow-xl);
        }

        .bibi-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        @keyframes bibiPulse {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.3), var(--shadow-lg);
            }

            50% {
                box-shadow: 0 0 40px rgba(59, 130, 246, 0.6), var(--shadow-xl);
            }
        }

        .bibi-speech {
            position: absolute;
            top: 20px;
            right: 70%;
            width: max-content;
            max-width: 180px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            color: var(--text-primary);
            padding: 16px 20px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 500;
            white-space: normal;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(59, 130, 246, 0.2);
            animation: speechFloat 3s ease-in-out infinite;
        }

        .bibi-speech::after {
            content: '';
            position: absolute;
            top: 25px;
            right: -8px;
            width: 0;
            height: 0;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
            border-left: 8px solid var(--glass-bg);
        }

        @keyframes speechFloat {

            0%,
            100% {
                transform: translateX(-50%) translateY(0);
            }

            50% {
                transform: translateX(-50%) translateY(-5px);
            }
        }

        /* Card de login moderno */
        .login-card {
            background: var(--gradient-card);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: var(--text-secondary);
            font-size: 16px;
        }

        /* Estilos do formulário mantidos */
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            display: block;
            color: var(--text-primary);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-container {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            background: rgba(30, 58, 138, 0.1);
            border: 2px solid transparent;
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .form-input::placeholder {
            color: var(--text-secondary);
        }

        .form-input:focus {
            border-color: var(--secondary-blue);
            background: rgba(30, 58, 138, 0.2);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .form-input:focus+.input-icon {
            color: var(--secondary-blue);
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .password-toggle:hover {
            color: var(--secondary-blue);
        }

        .login-button {
            width: 100%;
            padding: 16px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--neon-glow);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .login-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.5), var(--shadow-lg);
        }

        .login-button:hover::before {
            left: 100%;
        }

        .login-button:active {
            transform: translateY(0);
        }

        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Responsividade */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
                gap: 60px;
                text-align: center;
            }

            .brand-header {
                text-align: center;
            }

            .brand-title {
                font-size: 40px;
            }

            .bibi-container {
                width: 180px;
                height: 250px;
            }
        }

        @media (max-width: 768px) {
            .main-wrapper {
                padding: 16px;
            }

            .content-grid {
                gap: 40px;
            }

            .brand-title {
                font-size: 36px;
            }

            .brand-subtitle {
                font-size: 18px;
            }

            .login-card {
                padding: 32px 24px;
            }

        }

        @media (max-width: 480px) {
            .brand-title {
                font-size: 32px;
            }

            .login-card {
                padding: 24px 20px;
            }
        }

        /* Efeitos de interação */
        .form-input:focus~* .bibi-avatar {
            animation: bibiExcited 0.6s ease-in-out !important;
        }

        @keyframes bibiExcited {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            25% {
                transform: scale(1.05) rotate(2deg);
            }

            75% {
                transform: scale(1.05) rotate(-2deg);
            }
        }
    </style>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Background animado -->
    <div class="animated-background"></div>

    <!-- Partículas flutuantes -->
    <div class="floating-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="main-wrapper">
        <div class="content-grid">
            <!-- Seção de informações e BIBI -->
            <div class="info-section">
                <div class="brand-header">

                    <h1 class="brand-title">BigCard IA</h1>
                    <p class="brand-subtitle">O painel inteligente com assistente IA para otimizar seu trabalho</p>

                </div>

                <div class="bibi-section">
                    <div class="bibi-container">
                        <div class="bibi-speech">
                            Olá! Sou a BIBI 👋 Pronta para ajudar!
                        </div>
                        <div class="bibi-avatar">
                            <img src="assets/bibi.png" alt="BIBI - Assistente Virtual">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card de login -->
            <div class="login-card">
                <div class="brand-logo">
                    <img src="./assets/Logo-BigCard.png" alt="BigCard Logo">
                </div>
                <div class="login-header">
                    <h2 class="login-title">Bem-vindo!</h2>
                    <p class="login-subtitle">Faça login para acessar com a sua conta</p>
                </div>

                <form id="loginForm" action="login.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Código</label>
                        <div class="input-container">
                            <input type="text" name="codigo" class="form-input" placeholder="Digite seu código"
                                maxlength="4" required>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Senha</label>
                        <div class="input-container">
                            <input type="password" name="senha" class="form-input" placeholder="Digite sua senha"
                                maxlength="6" id="passwordInput" required>
                            <i class="fas fa-lock input-icon"></i>
                            <i class="fas fa-eye password-toggle" id="passwordToggle"></i>
                        </div>
                    </div>

                    <button type="submit" class="login-button" id="loginButton">
                        <span class="loading-spinner" id="loadingSpinner"></span>
                        <span id="buttonText">Entrar</span>
                    </button>
                    <?php

                    if (isset($_SESSION['erro_login'])) {
                        echo "<p class='text-danter'>" . $_SESSION['erro_login'] . "</p>";
                        unset($_SESSION['erro_login']);
                    }

                    ?>

                </form>

            </div>
        </div>
    </div>



    <script src="./js/login.js"></script>


    <?php
    if (isset($_SESSION['erro_login'])) {
        $mensagem = $_SESSION['erro_login'];
        echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Ops...',
            text: '{$mensagem}',
            confirmButtonColor: '#3b82f6'
        });
    </script>";
        unset($_SESSION['erro_login']);
    }

    if (isset($_SESSION['sucesso_login'])) {
        $mensagem = $_SESSION['sucesso_login'];
        echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sucesso!',
            text: '{$mensagem}',
            confirmButtonColor: '#3b82f6'
        });
    </script>";
        unset($_SESSION['sucesso_login']);
    }
    ?>
</body>

</html>