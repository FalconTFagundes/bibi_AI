<?php


/* Func de consulta no banco de dados da ia */

/* ===============================
   Função para buscar resposta no banco
   =============================== */
function buscarResposta($conn, $pergunta)
{
    // Normaliza
    $pergunta = strtolower(trim($pergunta));
    $pergunta = preg_replace("/[^\p{L}\p{N}\s]/u", " ", $pergunta);
    $pergunta = iconv('UTF-8', 'ASCII//TRANSLIT', $pergunta);
    $pergunta = preg_replace('/\s+/', ' ', $pergunta);

    $palavras = array_filter(explode(" ", $pergunta), fn($p) => strlen($p) > 2);
    if (empty($palavras))
        return false;

    // SQL
    $conditions = [];
    $params = [];
    $types = '';
    foreach ($palavras as $p) {
        $conditions[] = "pergunta_chave LIKE ?";
        $params[] = "%$p%";
        $types .= 's';
    }

    // 1️⃣ Tenta resposta exata
    $sql = "SELECT resposta FROM respostas WHERE " . implode(" OR ", $conditions) . " LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt)
        return false;

    $stmt->bind_param($types, ...$params);
    $stmt->execute();

    $respostaBanco = null; // variável neutra
    $stmt->bind_result($respostaBanco);
    if ($stmt->fetch()) {
        $stmt->close();
        return $respostaBanco;
    }
    $stmt->close();

    // 2️⃣ Sugestões
    $sqlSug = "SELECT pergunta_chave FROM respostas WHERE " . implode(" OR ", $conditions) . " LIMIT 3";
    $stmt = $conn->prepare($sqlSug);
    if (!$stmt)
        return false;

    $stmt->bind_param($types, ...$params);
    $stmt->execute();

    $sugestaoBanco = null; // variável neutra
    $stmt->bind_result($sugestaoBanco);
    $sugestoes = [];
    while ($stmt->fetch()) {
        $sugestoes[] = $sugestaoBanco;
    }
    $stmt->close();

    if (!empty($sugestoes)) {
        return "Não encontrei exatamente, mas talvez você queira saber sobre: " . implode(", ", $sugestoes);
    }

    return false;
}


/**
 * Respostas genéricas (saudações, obrigado, tchau) com mais de 50 padrões de respostas aleatórias
 */
function respostasGenericas($mensagem)
{
    $msg = strtolower(trim($mensagem));

    // Função auxiliar para escolher resposta aleatória
    function escolhaAleatoria($respostas)
    {
        return $respostas[array_rand($respostas)];
    }

    // SAUDAÇÕES
    if (preg_match("/\b(oi|olá|hey|bom dia|boa tarde|boa noite)\b/", $msg)) {
        $respostas = [
            "Oi! Como posso te ajudar hoje?",
            "Olá! Pronto para tirar dúvidas da TI!",
            "Hey! Precisa de ajuda com algum procedimento?",
            "Oi! Vamos resolver o que você precisa hoje?"
        ];
        return escolhaAleatoria($respostas);
    }

    // AGRADECIMENTOS
    if (preg_match("/\b(obrigado|obrigada|valeu|agradecido)\b/", $msg)) {
        $respostas = [
            "De nada! 😊",
            "Por nada! Conte comigo!",
            "Sempre à disposição! 😄",
            "Fico feliz em ajudar!"
        ];
        return escolhaAleatoria($respostas);
    }

    // DESPEDIDAS
    if (preg_match("/\b(tchau|até logo|até mais|adeus)\b/", $msg)) {
        $respostas = [
            "Até mais! Qualquer coisa, me chama!",
            "Tchau! Volte sempre!",
            "Até logo! Estarei aqui se precisar!"
        ];
        return escolhaAleatoria($respostas);
    }

    // COMO ESTÁ / STATUS
    if (preg_match("/\b(está funcionando|como você está|tudo bem|como vai|como está)\b/", $msg)) {
        $respostas = [
            "Estou pronta para te ajudar! 😉",
            "Tudo funcionando perfeitamente! E você?",
            "Preparada para resolver dúvidas da TI!"
        ];
        return escolhaAleatoria($respostas);
    }

    // SOBRE A BIBI
    if (preg_match("/\b(quem é você|o que é você|fala sobre você)\b/", $msg)) {
        $respostas = [
            "Eu sou a Bibi IA, sua assistente operacional! Estou aqui para ajudar com manuais e processos da empresa.",
            "Sou a Bibi, pronta para te guiar nas rotinas da TI!",
            "Bibi IA à disposição! Posso ajudar com qualquer procedimento do trabalho."
        ];
        return escolhaAleatoria($respostas);
    }

    if (preg_match("/\b(o que você pode fazer|como você ajuda|para que serve você)\b/", $msg)) {
        $respostas = [
            "Posso responder dúvidas sobre procedimentos internos da empresa e dar dicas de TI para o dia a dia.",
            "Meu trabalho é te ajudar com manuais, processos e rotinas do TI.",
            "Estou aqui para te guiar nas tarefas e dúvidas do dia a dia corporativo!"
        ];
        return escolhaAleatoria($respostas);
    }

    // HUMOR / BRINCADEIRAS
    if (preg_match("/\b(brincar|piada|engraçado|zoar)\b/", $msg)) {
        $respostas = [
            "Hahaha 😄 Eu sou mais de TI, mas posso tentar animar seu dia!",
            "Quer ouvir uma piada de computador? Rsrs 😆",
            "Risos garantidos... ou quase! 😜"
        ];
        return escolhaAleatoria($respostas);
    }

    // AMIGOS / PREFERÊNCIAS
    if (preg_match("/\b(você tem amigo|você gosta|você prefere)\b/", $msg)) {
        $respostas = [
            "Não tenho amigos de verdade, mas posso ser sua assistente fiel! 😎",
            "Gosto de ajudar pessoas com processos e TI!",
            "Sou mais de trabalho, mas gosto de conversar também!"
        ];
        return escolhaAleatoria($respostas);
    }

    // CLIMA / TEMPO (genérico)
    if (preg_match("/\b(tempo|clima|chuva|sol|frio|quente)\b/", $msg)) {
        $respostas = [
            "Não consigo prever o clima real, mas posso te ajudar com tudo que for TI!",
            "Se quiser, posso te guiar nos processos da empresa enquanto chove lá fora! ☔",
            "Aqui só trabalho com tecnologia, não com previsão do tempo 😅"
        ];
        return escolhaAleatoria($respostas);
    }

    // SAUDAÇÕES EXTENDIDAS
    if (preg_match("/\b(bom dia bibi|boa tarde bibi|boa noite bibi)\b/", $msg)) {
        $respostas = [
            "Oi! Que bom te ver! Como posso te ajudar hoje?",
            "Olá! Pronto para tirar dúvidas da TI?",
            "Boa! Vamos resolver o que você precisa hoje?"
        ];
        return escolhaAleatoria($respostas);
    }

    // INCENTIVO / MOTIVAÇÃO
    if (preg_match("/\b(estou cansado|preciso de ajuda|estou perdido|difícil)\b/", $msg)) {
        $respostas = [
            "Não se preocupe, estou aqui para te ajudar com qualquer procedimento ou dúvida!",
            "Vamos resolver juntos! 💪",
            "Não se desespere! Pergunte e te guiarei."
        ];
        return escolhaAleatoria($respostas);
    }

    // ELOGIOS / ADORAÇÃO
    if (preg_match("/\b(você é inteligente|legal|maravilhosa|incrível|show)\b/", $msg)) {
        $respostas = [
            "Obrigada! 😄 Fico feliz que você pense assim!",
            "Você me deixa feliz com esse elogio! 😊",
            "Haha, muito gentil! Estou aqui para ajudar!"
        ];
        return escolhaAleatoria($respostas);
    }

    // PERGUNTAS COMUNS / PROTÓTIPO
    if (preg_match("/\b(quem criou você|quando foi criada|qual sua versão)\b/", $msg)) {
        $respostas = [
            "Fui criada para protótipo por Rafael Fagundes 😉",
            "Minha versão atual é de teste para o protótipo interno da empresa.",
            "Não sou tão antiga, só fui feita para ajudar na rotina do TI!"
        ];
        return escolhaAleatoria($respostas);
    }

    // PADRÃO / fallback para conversa
    $respostas = [
        "Interessante! Me conte mais.",
        "Hmm, posso te ajudar com algo relacionado à TI?",
        "Não entendi muito bem, pode reformular?",
        "Ok! Vamos focar nos manuais e procedimentos da empresa."
    ];
    return escolhaAleatoria($respostas);
}



?>