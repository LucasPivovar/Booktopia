<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Pegando dados do POST (ajustado para bater com o formulário)
    $nome = $_POST["nome"] ?? '';
    $email = $_POST["email"] ?? '';
    $senha = $_POST["password"] ?? '';

    // Validação básica
    if (empty($nome) || empty($email) || empty($senha)) {
        header("Location: ../auth.php?error=empty_fields");
        exit();
    }

    // Verifica se usuário ou e-mail já existem para evitar duplicados
    $query_check = "SELECT * FROM users WHERE nome = ? OR email = ?";
    $stmt_check = $db->prepare($query_check);
    $stmt_check->bind_param("ss", $nome, $email);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        header("Location: ../auth.php?error=user_exists");
        exit();
    }

    // Insere o novo usuário (sem hash por enquanto, conforme pedido)
    $sql = "INSERT INTO users (nome, email, senha, tipo) VALUES (?, ?, ?, 'leitor')";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $senha);

    if ($stmt->execute()) {
        header("Location: ../auth.php?status=success_cadastro");
    } else {
        header("Location: ../auth.php?error=db_error");
    }
    
    $stmt->close();
    $db->close();
    exit();
} else {
    header("Location: ../auth.php");
    exit();
}