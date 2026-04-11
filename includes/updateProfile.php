<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $cropped_image = $_POST['cropped_image'] ?? '';

    $fotoPath = $_SESSION['user_foto']; // keep current

    // If a new cropped image was provided
    if (!empty($cropped_image)) {
        // format is: data:image/jpeg;base64,....
        $parts = explode(',', $cropped_image);
        if (count($parts) == 2) {
            $data = base64_decode($parts[1]);
            $fileName = time() . '_' . $user_id . '.jpg';
            $dest_path = '../assets/img/' . $fileName;
            
            if (file_put_contents($dest_path, $data)) {
                $fotoPath = 'assets/img/' . $fileName;
            }
        }
    }

    $sql = "UPDATE users SET nome = ?, email = ?, foto = ? WHERE idUsuario = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("sssi", $nome, $email, $fotoPath, $user_id);
    
    if ($stmt->execute()) {
        // Update session
        $_SESSION['user_nome'] = $nome;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_foto'] = $fotoPath;
        header("Location: ../perfil.php?status=success");
    } else {
        header("Location: ../perfil.php?error=db");
    }
    $stmt->close();
} else {
    header("Location: ../index.php");
}
$db->close();
exit();
?>
