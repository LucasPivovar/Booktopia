<?php
session_start();
if (!isset($_SESSION['user_tipo']) || $_SESSION['user_tipo'] !== 'admin') {
    die('Acesso negado. Apenas administradores podem acessar esta página.');
}
require_once "./includes/db.php"; // Certifique-se que este caminho está correto

function getOptions($db, $tabela, $id_col, $nome_col)
{
    $sql = "SELECT $id_col, $nome_col FROM $tabela ORDER BY $nome_col";
    return $db->query($sql);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<body>
    <?php if (isset($_GET['status']) && $_GET['status'] == 'sucesso'): ?>
        <div class="alert alert-success">Livro adicionado com sucesso!</div>
    <?php endif; ?>
    <form action="includes/saveBooks.php" method="POST" enctype="multipart/form-data">
        <label>Autor:</label>
        <select name="id_autor" required>
            <option value="">Selecione...</option>
            <?php $res = getOptions($db, "autores", "idautor", "nome");
            while ($row = $res->fetch_assoc())
                echo "<option value='{$row['idautor']}'>{$row['nome']}</option>"; ?>
        </select>

        <label>Gênero:</label>
        <select name="id_genero" required>
            <option value="">Selecione...</option>
            <?php $res = getOptions($db, "generos", "idgenero", "nome");
            while ($row = $res->fetch_assoc())
                echo "<option value='{$row['idgenero']}'>{$row['nome']}</option>"; ?>
        </select>

        <label>Editora:</label>
        <select name="id_editora" required>
            <option value="">Selecione...</option>
            <?php $res = getOptions($db, "editoras", "ideditora", "nome");
            while ($row = $res->fetch_assoc())
                echo "<option value='{$row['ideditora']}'>{$row['nome']}</option>"; ?>
        </select>

        <label>País:</label>
        <select name="id_pais" required>
            <option value="">Selecione...</option>
            <?php $res = getOptions($db, "paises", "idpais", "nome");
            while ($row = $res->fetch_assoc())
                echo "<option value='{$row['idpais']}'>{$row['nome']}</option>"; ?>
        </select>

        <label>Idioma:</label>
        <select name="id_idioma" required>
            <option value="">Selecione...</option>
            <?php $res = getOptions($db, "idiomas", "ididioma", "nome");
            while ($row = $res->fetch_assoc())
                echo "<option value='{$row['ididioma']}'>{$row['nome']}</option>"; ?>
        </select>

        <label>Capa:</label>
        <input type="file" name="capa" required>

        <label>Nota:</label>
        <input type="number" name="nota" required>

        <label>Título:</label>
        <input type="text" name="titulo" required>

        <label>Ano:</label>
        <input type="number" name="ano_publicacao" required>

        <label>Páginas:</label>
        <input type="number" name="paginas" required>

        <label>Resumo:</label>
        <textarea name="resumo" required></textarea>

        <button type="submit">Salvar Livro</button>
    </form>
</body>

</html>