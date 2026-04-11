<?php
session_start();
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
$where = [];
$params = [];
$types = "";

if (!empty($_GET['search'])) {
    $searchTerm = '%' . $_GET['search'] . '%';
    $where[] = "(b.titulo LIKE ? OR a.nome LIKE ?)";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

if (!empty($_GET['genero'])) {
    $where[] = "b.id_genero = ?";
    $params[] = $_GET['genero'];
    $types .= "i";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$sqlGeneros = "SELECT idgenero, nome FROM generos ORDER BY nome";
$resultGeneros = mysqli_query($db, $sqlGeneros);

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
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['user_tipo'] === 'admin'): ?>
                    <button onclick="window.location.href='addBooks.php'">Adicionar Livro</button>
                    <button onclick="window.location.href='addEntities.php'">Opções</button>
                <?php endif; ?>
                
                <div class="profile-dropdown">
                    <img src="<?= htmlspecialchars($_SESSION['user_foto'] ?? 'assets/img/default-avatar.png') ?>" alt="Perfil">
                    <div class="dropdown-content">
                        <a href="perfil.php">Meu Perfil</a>
                        <a href="includes/logout.php">Sair</a>
                    </div>
                </div>
            <?php else: ?>
                <button onclick="window.location.href='auth.php'">Login / Cadastrar</button>
            <?php endif; ?>
        </div>
    </header>
    <section class="hero">
        <?php if (!empty($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <?php if (!empty($_GET['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <div class="hero-header">
            <h2>Encontre os livros ideais para você</h2>
            <form class="search" method="GET" action="index.php">
                <input type="text" name="search" placeholder="Digite o título ou autor" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <select name="genero">
                    <option value="">Todos os Gêneros</option>
                    <?php while ($g = mysqli_fetch_assoc($resultGeneros)): ?>
                        <option value="<?= $g['idgenero'] ?>" <?= (isset($_GET['genero']) && $_GET['genero'] == $g['idgenero']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['nome']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" style="padding: 10px 15px; border: 1px solid #ccc; background: #fff; cursor: pointer; border-radius: 5px;">Buscar</button>
                <a href="index.php" style="padding: 10px 15px; border: 1px solid #ccc; background: #fff; text-decoration: none; border-radius: 5px; color:#333;">Limpar</a>
            </form>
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
                if (isset($_SESSION['user_id'])) {
                    echo "<form method='POST' action='includes/addToList.php' style='margin-top:10px;'>";
                    echo "<input type='hidden' name='book_id' value='" . $row['idbooks'] . "'>";
                    echo "<button type='submit' style='padding:8px; border-radius:5px; border:1px solid #ccc; background:#fff; cursor:pointer; width:100%; transition:background 0.3s;'>➕ Colocar na Lista</button>";
                    echo "</form>";
                } else {
                    echo "<form method='GET' action='auth.php' style='margin-top:10px;'>";
                    echo "<button type='submit' style='padding:8px; border-radius:5px; border:1px solid #ccc; background:#f9f9f9; color:#666; cursor:pointer; width:100%;'>Faça Login para Salvar</button>";
                    echo "</form>";
                }
                echo "</div>";
            }
            ?>
        </div>
    </section>
</body>
</html>