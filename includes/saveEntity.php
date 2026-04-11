<?php
session_start();
if (!isset($_SESSION['user_tipo']) || $_SESSION['user_tipo'] !== 'admin') {
    die('Acesso negado. Apenas administradores podem acessar esta página.');
}
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo = $_POST['tipo'] ?? '';
    $nome = $_POST['nome'] ?? '';

    if (empty($nome) || empty($tipo)) {
        header("Location: ../addEntities.php?status=erro&msg=Campos vazios");
        exit;
    }

    $tabela = "";
    switch ($tipo) {
        case 'autor':
            $tabela = "autores";
            break;
        case 'genero':
            $tabela = "generos";
            break;
        case 'editora':
            $tabela = "editoras";
            break;
        case 'pais':
            $tabela = "paises";
            break;
        default:
            header("Location: ../addEntities.php?status=erro&msg=Tipo inválido");
            exit;
    }

    $sql = "INSERT INTO $tabela (nome) VALUES (?)";
    $stmt = $db->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $nome);
        if ($stmt->execute()) {
            header("Location: ../addEntities.php?status=sucesso&tipo=$tipo");
        } else {
            header("Location: ../addEntities.php?status=erro&msg=Erro ao inserir no banco");
        }
        $stmt->close();
    } else {
        header("Location: ../addEntities.php?status=erro&msg=Erro na query");
    }

    $db->close();
}
