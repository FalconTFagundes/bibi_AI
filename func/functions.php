<?php
function listarGeral($campos, $tabela)
{
    $conn = conectar();

    $sqlLista = "SELECT $campos FROM $tabela";

    $result = $conn->query($sqlLista);

    if (!$result) {
        $conn->close();
        return 'Erro na consulta: ' . $conn->error;
    }

    if ($result->num_rows > 0) {
        $dados = $result->fetch_all(MYSQLI_ASSOC); // Obtém os dados
        $conn->close();
        return $dados;
    } else {
        $conn->close();
        return 'Vazio';
    }
}


function buscarUsuarioPorCodigo($codigo)
{
    $conn = conectar();

    $sql = "SELECT idfuncionarios, codFunc, nameFunc, senha FROM funcionarios WHERE codigo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    return $usuario ?: null; // retorna null se não encontrar
}

function excluirRegistro($tabela, $campoid, $id)
{
    $conn = conectar();

    $queryListar = $conn->prepare("DELETE FROM $tabela WHERE $campoid = ?");

    if (!$queryListar) {
        return 'Erro ao preparar a consulta: ' . $conn->error;
    }

    $queryListar->bind_param('i', $id);

    $executou = $queryListar->execute();
    $linhasAfetadas = $queryListar->affected_rows;

    $queryListar->close();
    $conn->close();

    if ($executou && $linhasAfetadas > 0) {
        return true;
    } elseif ($executou) {
        return false;
    } else {
        return 'Erro ao executar a consulta.';
    }
}

function cadastrarRegistro($tabela, $campos, $value1)
{
    $conn = conectar();

    $queryInsert = $conn->prepare("INSERT INTO $tabela ($campos) VALUES (?)");

    $queryInsert->bind_param("s", $value1);

    if ($queryInsert->execute()) {
        $idGravado = $conn->insert_id;
        return $idGravado;
    } else {
        return 'Vazio';
    }
}

function formatarDataHoraBr($data)
{
    return date('d/m/Y H:i:s', strtotime($data));
}



/* Func de consulta no banco de dados da ia */

function buscarResposta($conn, $pergunta) {
    $pergunta = strtolower(trim($pergunta));

    $sql = "SELECT resposta FROM respostas WHERE pergunta_chave LIKE ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $like = "%$pergunta%";
    $stmt->bind_param("s", $like);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        return $row['resposta'];
    } else {
        return "Desculpe, não encontrei uma resposta para isso.";
    }
}


?>