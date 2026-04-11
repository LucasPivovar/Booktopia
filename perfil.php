<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}
require_once "includes/db.php";

$user_id = $_SESSION['user_id'];

// Get user list
$sql = "SELECT b.titulo, b.capa, g.nome AS genero 
        FROM user_list ul 
        JOIN books b ON ul.idbooks = b.idbooks 
        LEFT JOIN generos g ON b.id_genero = g.idgenero 
        WHERE ul.idUsuario = ?";
$stmt = $db->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$resultList = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil - Booktopia</title>
    <link rel="stylesheet" href="./assets/style/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <style>
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; }
        .tab { padding: 10px 20px; cursor: pointer; background: #ddd; border-radius: 5px; }
        .tab.active { background: #333; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .list-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; }
        .list-item { border: 1px solid #ccc; padding: 10px; text-align: center; border-radius: 5px; background: #fff;}
        .list-item img { width: 100%; height: 200px; object-fit: cover; }
    </style>
</head>
<body>
    <header>
        <h1>Booktopia - Perfil</h1>
        <div class="auth-buttons">
            <button onclick="window.location.href='index.php'">Voltar para Home</button>
            <div class="profile-dropdown">
                <img src="<?= htmlspecialchars($_SESSION['user_foto'] ?? 'assets/img/default-avatar.png') ?>" alt="Perfil">
                <div class="dropdown-content">
                    <a href="includes/logout.php">Sair</a>
                </div>
            </div>
        </div>
    </header>

    <div class="hero">
        <?php if (!empty($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success">Perfil atualizado com sucesso!</div>
        <?php endif; ?>
        <?php if (!empty($_GET['error'])): ?>
            <div class="alert alert-danger">Erro ao atualizar perfil!</div>
        <?php endif; ?>

        <div class="tabs">
            <div class="tab active" onclick="switchTab('lista')">Minha Lista</div>
            <div class="tab" onclick="switchTab('config')">Configurações</div>
        </div>

        <div id="lista" class="tab-content active">
            <h2>Meus Livros Salvos</h2>
            <div class="list-grid" style="margin-top: 20px;">
                <?php while ($row = $resultList->fetch_assoc()): ?>
                    <div class="list-item">
                        <img src="<?= !empty($row['capa']) ? htmlspecialchars($row['capa']) : 'assets/img/default-cover.jpg' ?>">
                        <h4><?= htmlspecialchars($row['titulo']) ?></h4>
                        <p><?= htmlspecialchars($row['genero'] ?? 'N/A') ?></p>
                    </div>
                <?php endwhile; ?>
                <?php if($resultList->num_rows == 0) echo "<p>Sua lista está vazia.</p>"; ?>
            </div>
        </div>

        <div id="config" class="tab-content">
            <h2>Atualizar Perfil</h2>
            <div class="form-container">
                <form id="profileForm" action="includes/updateProfile.php" method="POST">
                    <div class="form-group">
                        <label>Nome:</label>
                        <input type="text" name="nome" value="<?= htmlspecialchars($_SESSION['user_nome']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Foto de Perfil (Envie para cortar):</label>
                        <input type="file" id="imageInput" accept="image/*">
                        <div style="margin-top:10px;">
                            <img id="img-preview" src="">
                        </div>
                    </div>
                    <input type="hidden" name="cropped_image" id="cropped_image">
                    <button type="submit" style="padding: 10px 20px; background: #333; color: white; border: none; cursor: pointer; border-radius: 5px;">Salvar Alterações</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script>
        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            event.target.classList.add('active');
        }

        let cropper;
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('img-preview');
        const croppedInput = document.getElementById('cropped_image');
        const form = document.getElementById('profileForm');

        imageInput.addEventListener('change', function(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    imagePreview.src = event.target.result;
                    if (cropper) cropper.destroy();
                    cropper = new Cropper(imagePreview, {
                        aspectRatio: 1,
                        viewMode: 1
                    });
                };
                reader.readAsDataURL(files[0]);
            }
        });

        form.addEventListener('submit', function(e) {
            if (cropper) {
                const canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
                croppedInput.value = canvas.toDataURL('image/jpeg');
            }
        });
    </script>
</body>
</html>
