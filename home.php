<?php
#Incluíndo arquivos de conexão do banco de daods
include_once './config/constantes.php';
include_once './config/conexao.php';
include_once './func/functions.php';

if (!isset($_SESSION['funcionario'])) {
    header("Location: index.php");
    exit;
}

//Teste de Login
/* echo "<h1>Bem-vindo, " . $_SESSION['funcionario']['nameFunc'] . "!</h1>"; */

/* fuc para pegar primeiro e último nome para a Bibi falar */
function primeiroUltimoNome($nomeCompleto)
{
    $partes = explode(" ", trim($nomeCompleto));
    $primeiro = $partes[0] ?? '';
    $ultimo = $partes[count($partes) - 1] ?? '';
    return $primeiro . ' ' . $ultimo;
}

$nomeExibido = primeiroUltimoNome($_SESSION['funcionario']['nameFunc']);


$resposta = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pergunta = $_POST['pergunta'] ?? '';
    $resposta = buscarResposta($pdo, $pergunta);
}


?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BigCard IA Assistant</title>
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
            --shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .header {
            background: var(--gradient-primary);
            padding: 24px 32px;
            text-align: center;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {

            0%,
            100% {
                transform: translateX(-100%);
            }

            50% {
                transform: translateX(100%);
            }
        }

        .header h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .header .logo {
            width: 170px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .header .logo img {
            width: 180px;
            object-fit: contain;
            padding: 4px;
        }

        .chat-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
            height: 100%;
            padding: 0 24px;
        }

        .messages {
            flex: 1;
            padding: 32px 0;
            overflow-y: auto;
            scroll-behavior: smooth;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .message {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            opacity: 0;
            transform: translateY(20px);
            animation: messageSlideIn 0.4s ease-out forwards;
        }

        @keyframes messageSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user {
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 75px;
            height: 75px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            position: relative;
        }

        .message.user .message-avatar {
            background: var(--gradient-primary);
            color: white;
        }

        .message.ai .message-avatar {
            background: var(--gradient-card);
            color: white;
            padding: 0;
            border: 3px solid var(--secondary-blue);
        }

        .message-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 21px;
        }

        .message-content {
            background: var(--card-bg);
            padding: 20px 24px;
            border-radius: 24px;
            max-width: 75%;
            line-height: 1.6;
            font-size: 16px;
            box-shadow: var(--shadow-soft);
            border: 1px solid var(--border-color);
            position: relative;
            backdrop-filter: blur(10px);
        }

        .message.user .message-content {
            background: var(--gradient-primary);
            color: white;
            border: none;
        }

        .message.ai .message-content {
            background: var(--gradient-card);
        }

        .message-content::before {
            content: '';
            position: absolute;
            top: 20px;
            width: 0;
            height: 0;
            border: 8px solid transparent;
        }

        .message.user .message-content::before {
            right: -16px;
            border-left-color: var(--secondary-blue);
        }

        .message.ai .message-content::before {
            left: -16px;
            border-right-color: var(--card-bg);
        }

        .input-container {
            padding: 24px 0 32px;
            background: transparent;
        }

        .input-form {
            display: flex;
            gap: 16px;
            background: var(--card-bg);
            padding: 8px;
            border-radius: 32px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }

        .message-input {
            flex: 1;
            padding: 16px 24px;
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 16px;
            outline: none;
            font-family: inherit;
            border-radius: 24px;
        }

        .message-input::placeholder {
            color: var(--text-secondary);
        }

        .send-button {
            padding: 16px 24px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 24px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-soft);
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 120px;
            justify-content: center;
        }

        .send-button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .send-button:active {
            transform: translateY(0);
        }

        .send-button:disabled {
            background: #64748b;
            cursor: not-allowed;
            transform: none;
        }

        .typing-indicator {
            display: none;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
            opacity: 0;
            transform: translateY(20px);
        }

        .typing-indicator.show {
            display: flex;
            animation: messageSlideIn 0.4s ease-out forwards;
        }

        .typing-dots {
            background: var(--gradient-card);
            padding: 20px 24px;
            border-radius: 24px;
            display: flex;
            gap: 6px;
            box-shadow: var(--shadow-soft);
            border: 1px solid var(--border-color);
        }

        .typing-dot {
            width: 10px;
            height: 10px;
            background: var(--accent-blue);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {

            0%,
            60%,
            100% {
                opacity: 0.3;
                transform: scale(1);
            }

            30% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
            transition: background 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-blue);
        }

        .welcome-message {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-secondary);
            font-size: 18px;
        }

        .welcome-message h2 {
            color: var(--secondary-blue);
            margin-bottom: 16px;
            font-size: 24px;
        }

        @media (max-width: 768px) {
            .header {
                padding: 20px 16px;
            }

            .header h1 {
                font-size: 24px;
            }

            .chat-container {
                padding: 0 16px;
            }

            .message-avatar {
                width: 65px;
                height: 65px;
                border-radius: 20px;
            }

            .message-content {
                max-width: 85%;
                padding: 16px 20px;
                font-size: 15px;
            }

            .input-form {
                gap: 12px;
                padding: 6px;
            }

            .message-input {
                padding: 14px 20px;
                font-size: 15px;
            }

            .send-button {
                padding: 14px 20px;
                min-width: 100px;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>
            <div class="logo">
                <img src="./assets/Logo-BigCard.png" alt="BigCard Logo">
            </div>
        </h1>
    </div>

    <div class="chat-container">
        <div class="messages" id="messages">
            <div class="message ai">
                <div class="message-avatar">
                    <img src="./assets/bibi.png" alt="Bibi IA">
                </div>
                <div class="message-content">
                    <strong>Olá, <?php echo $nomeExibido; ?>! 👋</strong><br><br>
                    Sou a Bibi, sua assistente virtual da BigCard! Como posso ajudar você hoje?
                </div>
            </div>
        </div>


        <div class="typing-indicator" id="typingIndicator">
            <div class="message-avatar">
                <img src="./assets/bibi.png" alt="Bibi IA">
            </div>
            <div class="typing-dots">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        </div>

        <div id="messages" class="messages-container"></div>

        <div class="input-container">
            <form class="input-form" id="chatForm">
                <input type="text" class="message-input" id="messageInput" name="pergunta"
                    placeholder="Digite sua mensagem..." autocomplete="off">
                <button type="submit" class="send-button" id="sendButton">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <div id="typingIndicator" class="typing-indicator">Bibi IA está digitando...</div>

        <script>
            const messagesContainer = document.getElementById('messages');
            const messageInput = document.getElementById('messageInput');
            const chatForm = document.getElementById('chatForm');
            const sendButton = document.getElementById('sendButton');
            const typingIndicator = document.getElementById('typingIndicator');

            function addMessage(content, isUser = false) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isUser ? 'user' : 'ai'}`;

                const avatarContent = isUser ? '<i class="fas fa-user"></i>' : '<img src="./assets/bibi.png" alt="Bibi IA">';

                messageDiv.innerHTML = `
            <div class="message-avatar">${avatarContent}</div>
            <div class="message-content">${content}</div>
        `;

                messagesContainer.appendChild(messageDiv);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }

            function showTyping() {
                typingIndicator.classList.add('show');
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }

            function hideTyping() {
                typingIndicator.classList.remove('show');
            }

            async function askAI(message) {
                showTyping();
                sendButton.disabled = true;
                sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';

                try {
                    const response = await fetch('process.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ pergunta: message })
                    });

                    const data = await response.json();
                    const texto = data.resposta || "⚠️ Nenhum resultado encontrado.";

                    setTimeout(() => {
                        addMessage(texto, false);
                    }, 500);

                } catch (error) {
                    setTimeout(() => {
                        addMessage("⚠️ Erro ao consultar o banco.", false);
                        console.error(error);
                    }, 500);
                } finally {
                    setTimeout(() => {
                        hideTyping();
                        sendButton.disabled = false;
                        sendButton.innerHTML = '<i class="fas fa-paper-plane"></i>';
                        messageInput.focus();
                    }, 500);
                }
            }

            chatForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const message = messageInput.value.trim();
                if (!message) return;

                addMessage(message, true);
                messageInput.value = '';

                askAI(message);
            });

            // Foco no input ao carregar
            messageInput.focus();

            // Efeito de digitação no placeholder
            const placeholders = [
                "Digite sua mensagem...",
                "Como posso ajudar você?",
                "Faça uma pergunta...",
                "Qual sua dúvida?"
            ];
            let placeholderIndex = 0;

            setInterval(() => {
                if (document.activeElement !== messageInput) {
                    placeholderIndex = (placeholderIndex + 1) % placeholders.length;
                    messageInput.placeholder = placeholders[placeholderIndex];
                }
            }, 3000);
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous"></script>


</body>

</html>