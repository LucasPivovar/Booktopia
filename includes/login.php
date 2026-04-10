<?php
require_once "db.php";

$nome = $_POST["name"];
$senha = $_POST["password"];

$sql = "SELECT * FROM users WHERE nome = ? AND senha = ?";

$stmt = $db->prepare($sql);
$stmt->bind_param("ss", $nome, $senha);
$stmt->execute();
$result = $stmt->get_result();

header("location: ../teste.php");