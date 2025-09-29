<?php
header('Content-Type: application/json');

include_once './config/constantes.php';
include_once './config/conexao.php';
include_once './func/functions.php';

// Conecta ao banco
$conn = conectar();

//recebimento
$data = json_decode(file_get_contents('php://input'), true);
$mensagem = trim($data['pergunta'] ?? '');

if (!$mensagem) {
    echo json_encode(['resposta' => 'Nenhuma mensagem encontrada.']);
    $conn->close();
    exit;
}


    // 1. respostas do banco
$respBanco = buscarResposta($conn, $mensagem);

if ($respBanco) {
    $resposta = $respBanco;


} else {
    // 2.respostas genéricas
    $resposta = respostasGenericas($mensagem) ?: "Não encontrei nada sobre isso, 
    mas posso tentar ajudar com outra pergunta.";
}

//Fecha a conexão e retorna
$conn->close();
echo json_encode(['resposta' => $resposta]);