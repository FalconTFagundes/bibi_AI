<?php
include_once './config/constantes.php';
include_once './config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'] ?? '';
    $senha  = $_POST['senha'] ?? '';

    if (!empty($codigo) && !empty($senha)) {
        $conn = conectar();

        // ativo = 'A' porque no seu banco é VARCHAR
        $stmt = $conn->prepare("SELECT idfuncionarios, idSetorFunc, codFunc, nameFunc 
                                FROM funcionarios 
                                WHERE codFunc = ? AND senha = ? AND ativo = 'A'");
        $stmt->bind_param("ss", $codigo, $senha);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $_SESSION['funcionario'] = $result->fetch_assoc();
            header("Location: home.php");
            exit;
        } else {
            $_SESSION['erro_login'] = "⚠️ Código ou senha inválidos, ou usuário inativo.";
            header("Location: index.php"); // onde está o formulário
            exit;
        }
    } else {
        $_SESSION['erro_login'] = "⚠️ Preencha todos os campos.";
        header("Location: index.php");
        exit;
    }
}
