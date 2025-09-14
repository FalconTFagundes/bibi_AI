<?php
header('Content-Type: application/json');

include_once './config/constantes.php';
include_once './config/conexao.php';
include_once './func/functions.php';

// Conectar ao banco
$conn = conectar();

// Pega os dados do fetch
$data = json_decode(file_get_contents('php://input'), true);
$pergunta = trim($data['pergunta'] ?? '');

// Consulta no banco usando a função do functions.php
$resposta = $pergunta ? buscarResposta($conn, $pergunta) : "Digite algo para eu buscar.";

// Fecha a conexão
$conn->close();

// Retorna em JSON
echo json_encode(['resposta' => $resposta]);
