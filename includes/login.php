<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["name"] ?? '';
    $senha = $_POST["password"] ?? '';

    if (empty($nome) || empty($senha)) {
        header("Location: ../auth.php?error=empty_fields");
        exit();
    }

    // Busca o usuário pelo nome e senha
    $sql = "SELECT * FROM users WHERE nome = ? AND senha = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ss", $nome, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Login realizado com sucesso
        $_SESSION['user_nome'] = $user['nome'];
        $_SESSION['user_email'] = $user['email'];
        // Note: use 'iduser' ou 'id' dependendo do nome da coluna de ID na sua tabela
        $_SESSION['user_id'] = $user['idUsuario']; 
        $_SESSION['user_foto'] = $user['foto'] ?? 'assets/img/default-avatar.png';
        $_SESSION['user_tipo'] = $user['tipo'];
        
        header("Location: ../index.php");
    } else {
        // Credenciais incorretas
        header("Location: ../auth.php?error=invalid_credentials");
    }
    
    $stmt->close();
    $db->close();
    exit();
} else {
    header("Location: ../auth.php");
    exit();
}