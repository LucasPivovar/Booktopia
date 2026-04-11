<?php
session_start();
if (!isset($_SESSION['user_tipo']) || $_SESSION['user_tipo'] !== 'admin') {
    die('Acesso negado. Apenas administradores podem acessar esta página.');
}
require_once "./includes/db.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Entidades - Booktopia</title>
    <link rel="stylesheet" href="./assets/style/style.css">
</head>
<body>
    <header>
        <h1>Booktopia - Adicionar Opções</h1>
        <div class="auth-buttons">
            <button onclick="window.location.href='index.php'">Voltar para Home</button>
            <button onclick="window.location.href='addBooks.php'">Adicionar Livro</button>
        </div>
    </header>

    <section class="forms-section">
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sucesso'): ?>
            <div class="alert alert-success">Adicionado com sucesso!</div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] == 'erro'): ?>
            <div class="alert alert-danger">Erro: <?= htmlspecialchars($_GET['msg'] ?? '') ?></div>
        <?php endif; ?>

        <div class="entity-forms-container">
            <!-- Adicionar Autor -->
            <form action="includes/saveEntity.php" method="POST" class="entity-form">
                <h3>Adicionar Autor</h3>
                <input type="hidden" name="tipo" value="autor">
                <label>Nome do Autor:</label>
                <input type="text" name="nome" required placeholder="Ex: J.R.R. Tolkien">
                <button type="submit">Salvar Autor</button>
            </form>

            <!-- Adicionar Gênero -->
            <form action="includes/saveEntity.php" method="POST" class="entity-form">
                <h3>Adicionar Gênero</h3>
                <input type="hidden" name="tipo" value="genero">
                <label>Nome do Gênero:</label>
                <input type="text" name="nome" required placeholder="Ex: Fantasia">
                <button type="submit">Salvar Gênero</button>
            </form>

            <!-- Adicionar Editora -->
            <form action="includes/saveEntity.php" method="POST" class="entity-form">
                <h3>Adicionar Editora</h3>
                <input type="hidden" name="tipo" value="editora">
                <label>Nome da Editora:</label>
                <input type="text" name="nome" required placeholder="Ex: HarperCollins">
                <button type="submit">Salvar Editora</button>
            </form>

            <!-- Adicionar País -->
            <form action="includes/saveEntity.php" method="POST" class="entity-form">
                <h3>Adicionar País</h3>
                <input type="hidden" name="tipo" value="pais">
                <label>Nome do País:</label>
                <input type="text" name="nome" required placeholder="Ex: Brasil">
                <button type="submit">Salvar País</button>
            </form>
        </div>
    </section>
</body>
</html>
