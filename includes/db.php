<?php
$db = new mysqli(
    "localhost",
    "root",
    "1234",
    "booktopia"
);

if ($db->connect_error) {
    die("Erro de conexão: " . $db->connect_error);
}
?>