<?php
session_start();
if (!isset($_SESSION['user_tipo']) || $_SESSION['user_tipo'] !== 'admin') {
    die('Acesso negado. Apenas administradores podem acessar esta página.');
}
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $id_autor = $_POST['id_autor'];
    $id_editora = $_POST['id_editora'];
    $id_pais = $_POST['id_pais'];
    $id_idioma = $_POST['id_idioma'];
    $id_genero = $_POST['id_genero'];
    $ano = $_POST['ano_publicacao'];
    $paginas = $_POST['paginas'];
    $resumo = $_POST['resumo'];
    $nota = $_POST['nota'];

    // Lógica de Upload da Capa
    $capa = "";
    if (isset($_FILES['capa']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['capa']['tmp_name'];
        $fileName = $_FILES['capa']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Formatos permitidos
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            // Gera um nome único para evitar sobrescrever arquivos
            $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
            $uploadFileDir = '../uploads/';
            $dest_path = $uploadFileDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $capa = "uploads/" . $newFileName; // Caminho relativo para o Banco de Dados
            } else {
                die("Erro ao mover o arquivo para o diretório de uploads.");
            }
        } else {
            die("Extensão de arquivo não permitida. Use JPG, PNG ou WEBP.");
        }
    } else {
        die("Erro no upload da capa. Código do erro: " . ($_FILES['capa']['error'] ?? 'Não enviado'));
    }

    // Query com todas as 9 colunas
    $sql = "INSERT INTO books (titulo, id_autor, id_editora, id_pais, id_idioma, id_genero, ano_publicacao, paginas, resumo, capa, nota) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("siiiiiiisss", $titulo, $id_autor, $id_editora, $id_pais, $id_idioma, $id_genero, $ano, $paginas, $resumo, $capa, $nota);

    if ($stmt->execute()) {
        header("Location: ../addBooks.php?status=sucesso");
    } else {
        echo "Erro crítico no banco: " . $stmt->error;
    }

    $stmt->close();
    $db->close();
}