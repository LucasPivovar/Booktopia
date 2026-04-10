<?php
/**
 * Carrega variáveis de ambiente de um arquivo .env
 */
function loadEnv($path)
{
    if (!file_exists($path)) {
        return false;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;

        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $value = trim($parts[1]);
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }
    return true;
}

// Carrega o .env localizado na raiz do projeto
loadEnv(__DIR__ . '/../.env');

$db = new mysqli(
    $_ENV['DB_HOST'] ?? "localhost",
    $_ENV['DB_USER'] ?? "root",
    $_ENV['DB_PASS'] ?? "",
    $_ENV['DB_NAME'] ?? "booktopia"
);

if ($db->connect_error) {
    die("Erro de conexão: " . $db->connect_error);
}
?>