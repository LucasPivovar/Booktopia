<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $book_id = $_POST['book_id'] ?? null;
    $user_id = $_SESSION['user_id'];

    if ($book_id) {
        $sql = "SELECT idlist FROM user_list WHERE idUsuario = ? AND idbooks = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ii", $user_id, $book_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            $stmtInsert = $db->prepare("INSERT INTO user_list (idUsuario, idbooks) VALUES (?, ?)");
            $stmtInsert->bind_param("ii", $user_id, $book_id);
            $stmtInsert->execute();
            $stmtInsert->close();
            $stmt->close();
            $db->close();
            header("Location: ../index.php?msg=" . urlencode("Livro adicionado à sua lista com sucesso!"));
            exit();
        } else {
            $stmt->close();
            $db->close();
            header("Location: ../index.php?error=" . urlencode("Este livro já está na sua lista!"));
            exit();
        }
    }
}
$db->close();
header("Location: ../index.php");
exit();
?>
