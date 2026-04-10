<?php
require_once "includes/db.php";

$sql = "SELECT b.*, 
               a.nome AS autor, 
               e.nome AS editora, 
               p.nome AS pais, 
               i.nome AS idioma, 
               g.nome AS genero
        FROM books b
        LEFT JOIN autores a  ON b.id_autor = a.idautor
        LEFT JOIN editoras e ON b.id_editora = e.ideditora
        LEFT JOIN paises p   ON b.id_pais = p.idpais
        LEFT JOIN idiomas i  ON b.id_idioma = i.ididioma
        LEFT JOIN generos g  ON b.id_genero = g.idgenero";

$result = mysqli_query($db, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booktopia</title>
    <link rel="stylesheet" href="./assets/style/style.css">
</head>

<body>
    <header>
        <h1>Booktopia</h1>
        <div class="auth-buttons">
            <button>Login</button>
            <button>Cadastrar</button>
        </div>
    </header>
    <section class="hero">
        <div class="hero-header">
            <h2>Encontre os livros ideais para você</h2>
            <div class="search">
                <input type="text" placeholder="Digite o título ou autor">
                <button>Buscar</button>
            </div>
        </div>

        <div class="hero-list">
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $capa = !empty($row['capa']) ? $row['capa'] : 'assets/img/default-cover.jpg';
                echo "<div class='book-card'>";
                echo "<img src='$capa' alt='Capa do livro'>";
                echo "<h3>" . $row['titulo'] . "</h3>";
                echo "<p><strong>Autor:</strong> " . ($row['autor'] ?? 'Desconhecido') . "</p>";
                echo "<p><strong>Idioma:</strong> " . ($row['idioma'] ?? 'N/A') . "</p>";
                echo "<p class='nota'>⭐ " . $row['nota'] . "</p>";
                echo "<p><strong>Gênero:</strong> " . ($row['genero'] ?? 'N/A') . "</p>";
                echo "<p><strong>Editora:</strong> " . ($row['editora'] ?? 'N/A') . "</p>";
                echo "<p><strong>País:</strong> " . ($row['pais'] ?? 'N/A') . "</p>";
                echo "<p><strong>Ano:</strong> " . ($row['ano_publicacao'] ?? 'N/A') . "</p>";
                echo "<p><strong>Páginas:</strong> " . ($row['paginas'] ?? 'N/A') . "</p>";
                echo "<p><strong>Resumo:</strong> " . ($row['resumo'] ?? 'N/A') . "</p>";
                echo "</div>";
            }
            ?>
        </div>
    </section>
</body>

</html>