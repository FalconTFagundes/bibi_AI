<?php
session_start();

// Evita warnings/notices no output
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

include_once './config/constantes.php';
include_once './config/conexao.php';

// Define que a resposta será JSON
header('Content-Type: application/json; charset=utf-8');

$response = [
    'status' => 'error',
    'message' => 'Ocorreu um erro inesperado.'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $codigo = $_POST['codigo'] ?? '';
    $senha  = $_POST['senha'] ?? '';

    if (!empty($codigo) && !empty($senha)) {

        $conn = conectar();

        // Prepara consulta segura
        $stmt = $conn->prepare("SELECT idfuncionarios, idSetorFunc, codFunc, nameFunc 
                                FROM funcionarios 
                                WHERE codFunc = ? AND senha = ? AND ativo = 'A'");
        $stmt->bind_param("ss", $codigo, $senha);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $_SESSION['funcionario'] = $result->fetch_assoc();
            $response = [
                'status' => 'success',
                'message' => 'Bem-vindo(a)! Redirecionando para a página inicial...'
            ];
        } else {
            $response = [
                'status' => 'error',
                'message' => '⚠️ Código ou senha inválidos, ou usuário inativo.'
            ];
        }

    } else {
        $response = [
            'status' => 'error',
            'message' => '⚠️ Preencha todos os campos.'
        ];
    }
}

// Retorna JSON e garante que nada mais será impresso
echo json_encode($response);
exit;
