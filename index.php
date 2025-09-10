<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php
    #Incluíndo arquivos de conexão do banco de daods
    include_once './config/constantes.php';
    include_once './config/conexao.php';
    include_once './func/functions.php';
    ?>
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
            --dark-bg: #162442;
            --card-bg: #314669;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --border-color: #334155;
            --gradient-primary: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            --gradient-card: linear-gradient(145deg, #1e293b 0%, #334155 100%);
            --gradient-bg: linear-gradient(135deg, #0f172a 0%, #1e293b 25%, #334155 50%, #1e293b 75%, #0f172a 100%);
            --shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            background: var(--gradient-bg);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(96, 165, 250, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(30, 58, 138, 0.1) 0%, transparent 50%);
            animation: backgroundPulse 8s ease-in-out infinite;
        }

        @keyframes backgroundPulse {

            0%,
            100% {
                opacity: 0.7;
            }

            50% {
                opacity: 1;
            }
        }

        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }

        .shape {
            position: absolute;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.1), rgba(96, 165, 250, 0.05));
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            left: 70%;
            animation-delay: -5s;
        }

        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            left: 30%;
            animation-delay: -10s;
        }

        .shape:nth-child(4) {
            width: 100px;
            height: 100px;
            left: 90%;
            animation-delay: -15s;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
            }
        }

        /* Container principal que vai alinhar BIBI e o card */
        .main-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1200px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 60px;
            padding: 24px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            flex-shrink: 0;
        }

        .login-card {
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
            animation: cardSlideUp 0.8s ease-out;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 32px 32px 0 0;
        }

        /* BIBI - Assistente Virtual - FORA DO CARD */
        .bibi-container {
            position: relative;
            width: 300px;
            height: 450px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            opacity: 0;
            animation: bibiSlideIn 1s ease-out 0.5s forwards;
        }

        .bibi-avatar {
            width: 350px;
            height: 450px;
            border-radius: 30px;
            background: var(--gradient-primary);
            padding: 6px;
            box-shadow: 0 0 40px rgba(93, 144, 226, 0.5);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            animation: bibiGlow 4s ease-in-out infinite;
        }


        .bibi-avatar img {
            width: 100%;
            height: 100%;
            object-position: center;
            border-radius: 24px;
            margin-top: 2%;
        }



        .bibi-speech-bubble {
            position: absolute;
            top: 20px;
            left: -250px;
            background: rgba(59, 130, 246, 0.95);
            color: white;
            padding: 16px 20px;
            border-radius: 20px 20px 20px 4px;
            font-size: 15px;
            font-weight: 500;
            max-width: 220px;
            box-shadow: var(--shadow-lg);
            opacity: 0;
            transform: translateX(-20px) scale(0.8);
            animation: speechBubbleShow 0.8s ease-out 1.5s forwards;
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        .bibi-speech-bubble::after {
            content: '';
            position: absolute;
            top: 20px;
            right: -10px;
            width: 0;
            height: 0;
            border-left: 10px solid rgba(59, 130, 246, 0.95);
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
        }

        /* Nome da BIBI */
        .bibi-name {
            background: rgba(30, 58, 138, 0.9);
            color: var(--text-primary);
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            backdrop-filter: blur(10px);
            margin-top: 20px;
            box-shadow: var(--shadow-lg);
            opacity: 0;
            animation: bibiNameShow 0.6s ease-out 2s forwards;
        }

        /* Animações da BIBI */
        @keyframes bibiSlideIn {
            0% {
                opacity: 0;
                transform: translateX(-80px) scale(0.8);
            }

            50% {
                opacity: 0.7;
                transform: translateX(10px) scale(1.05);
            }

            100% {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes bibiGlow {

            0%,
            100% {
                box-shadow: 0 0 40px rgba(59, 130, 246, 0.5);
            }

            50% {
                box-shadow: 0 0 60px rgba(59, 130, 246, 0.8), 0 0 100px rgba(96, 165, 250, 0.4);
            }
        }

        @keyframes bibiRotateGlow {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes speechBubbleShow {
            0% {
                opacity: 0;
                transform: translateX(-20px) scale(0.8);
            }

            50% {
                transform: translateX(10px) scale(1.05);
            }

            100% {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes bibiNameShow {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Interação com os inputs - efeito na BIBI */
        .form-input:focus~* .bibi-avatar,
        .form-input:focus+*+*+* .bibi-avatar {
            animation: bibiExcited 1s ease-in-out !important;
        }

        @keyframes bibiExcited {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            25% {
                transform: scale(1.03) rotate(1deg);
            }

            75% {
                transform: scale(1.03) rotate(-1deg);
            }
        }

        @keyframes cardSlideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-container {
            width: 120px;
            height: 120px;
            margin: 0 auto 24px;
            background: var(--gradient-primary);
            border-radius: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .logo-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            animation: logoShimmer 3s ease-in-out infinite;
        }

        @keyframes logoShimmer {

            0%,
            100% {
                transform: translateX(-100%);
            }

            50% {
                transform: translateX(100%);
            }
        }

        .logo-container img {
            width: 90px;
            height: auto;
            object-fit: contain;
            position: relative;
            z-index: 1;
        }

        .logo-container i {
            font-size: 48px;
            color: white;
            position: relative;
            z-index: 1;
        }

        .welcome-text {
            color: var(--text-primary);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subtitle-text {
            color: var(--text-secondary);
            font-size: 16px;
            line-height: 1.5;
        }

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
            box-shadow: var(--shadow-soft);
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
            box-shadow: var(--shadow-lg);
        }

        .login-button:hover::before {
            left: 100%;
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button:disabled {
            background: #64748b;
            cursor: not-allowed;
            transform: none;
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

        .bibi-excited {
            animation: bibiExcited 1s ease-in-out;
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
            .main-container {
                flex-direction: column-reverse;
                gap: 40px;
                max-width: 500px;
            }

            .bibi-container {
                width: 200px;
                height: 300px;
                align-self: flex-end;
                transform: translateX(0);
            }

            .bibi-avatar {
                width: 180px;
                height: 280px;
            }

            .bibi-speech-bubble {
                top: 10px;
                left: -200px;
                font-size: 14px;
                max-width: 180px;
            }
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 16px;
            }

            .login-card {
                padding: 32px 24px;
                border-radius: 24px;
            }

            .bibi-container {
                width: 160px;
                height: 240px;
            }

            .bibi-avatar {
                width: 140px;
                height: 220px;
                border-radius: 20px;
            }

            .bibi-avatar::before {
                border-radius: 20px;
            }

            .bibi-placeholder {
                border-radius: 16px;
            }

            .bibi-placeholder i {
                font-size: 50px;
            }

            .bibi-placeholder .placeholder-text {
                font-size: 14px;
            }

            .bibi-speech-bubble {
                font-size: 12px;
                max-width: 140px;
                padding: 12px 16px;
                top: 10px;
                left: -150px;
            }

            .bibi-name {
                font-size: 12px;
                padding: 8px 16px;
                margin-top: 15px;
            }

            .logo-container {
                width: 100px;
                height: 100px;
                border-radius: 24px;
            }

            .logo-container img {
                width: 70px;
            }

            .logo-container i {
                font-size: 40px;
            }

            .welcome-text {
                font-size: 24px;
            }

            .subtitle-text {
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .bibi-container {
                width: 120px;
                height: 180px;
            }

            .bibi-avatar {
                width: 100px;
                height: 160px;
            }

            .bibi-speech-bubble {
                font-size: 11px;
                max-width: 120px;
                padding: 10px 14px;
                left: -130px;
            }
        }
    </style>
</head>

<body>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php

    $coletaFunc = listarGeral('idfuncionarios, idSetorFunc, codFunc, nameFunc, ativo, senha', 'funcionarios');
    foreach ($coletaFunc as $itemColeta) {
        $idFunc = $itemColeta['idfuncionarios'];
        $idSetorFunc = $itemColeta['idSetorFunc'];
        $func = $itemColeta['nameFunc'];
        $codigoFunc = $itemColeta['codFunc'];
        $ativoFunc = $itemColeta['ativo'];
        $senhaFunc = $itemColeta['senha'];
    }
    ?>



    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="main-container">

        <div class="bibi-container">
            <div class="bibi-avatar">
                <img src="assets/bibi.png" alt="BIBI - Assistente Virtual">
            </div>

            <div class="bibi-speech-bubble">
                Olá! Sou a BIBI, sua assistente virtual. Pronto para entrar? 👋
            </div>

            <div class="bibi-name">BIBI</div>
        </div>

        <!-- Card de Login -->
        <div class="login-container">
            <div class="login-card">
                <div class="logo-section">
                    <div class="logo-container">
                        <img src="./assets/Logo-BigCard.png" alt="BigCard Logo">

                    </div>
                    <h1 class="welcome-text">Bem-vindo!</h1>
                    <p class="subtitle-text">Entre na sua conta BigCard para acessar sua assistente IA</p>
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