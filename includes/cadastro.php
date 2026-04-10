<?php
require_once "db.php";

$nome = $_POST["name"];
$email = $_POST["email"];
$senha = $_POST["password"];

$query_check = "SELECT * FROM users WHERE nome = ? AND email = ?";
$stmt_check = $db->prepare($query_check);
$stmt_check->bind_param("ss", $nome, $email);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    exit();
    header("location: ../auth.php");
}

$sql = "INSERT INTO users (nome, email, senha) VALUES ( ?, ?, ? )";

$stmt = $db->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $senha);
$stmt->execute();

header("location: ../teste.php");