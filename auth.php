<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <section class="auth" style="margin-top: 20px;">
        <?php if (!empty($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php 
                    if ($_GET['error'] == 'invalid_credentials') echo 'Nome ou senha inválidos!';
                    else if ($_GET['error'] == 'user_exists') echo 'Este nome ou email já está cadastrado!';
                    else if ($_GET['error'] == 'empty_fields') echo 'Preencha todos os campos corretamente!';
                    else echo htmlspecialchars($_GET['error']);
                ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($_GET['status']) && $_GET['status'] == 'success_cadastro'): ?>
            <div class="alert alert-success">Cadastro realizado com sucesso! Faça login abaixo.</div>
        <?php endif; ?>
        <div class="auth-container">
            <div class="auth-header">
                <h2>Login</h2>
            </div>
            <div class="auth-body">
                <form action="includes/login.php" method="post">
                    <div class="form-group">
                        <label for="name">Nome</label>
                        <input type="text" id="name" name="name">
                    </div>
                    <div class="form-group">
                        <label for="password">Senha</label>
                        <input type="password" id="password" name="password">
                    </div>
                    <button type="submit">Login</button>
                </form>
                <p>Não tem uma conta? <a href="#">Cadastre-se</a></p>
            </div>
        </div>
        <div class="auth-container">
            <div class="auth-header">
                <h2>Cadastro</h2>
            </div>
            <div class="auth-body">
                <form action="includes/cadastro.php" method="post">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Senha</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit">Cadastrar</button>
                </form>
                <p>Já tem uma conta? <a href="#">Faça login</a></p>
            </div>
        </div>
    </section>
</body>

</html>