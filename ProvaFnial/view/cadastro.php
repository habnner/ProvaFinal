<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Rede Social</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #121212;
        }
        .card {
            background-color: #1e1e1e;
            color: #fff;
            border: 1px solid #333;
        }
        .form-control, .form-select {
            background-color: #2b2b2b;
            border: 1px solid #444;
            color: #fff;
        }
        .form-control:focus, .form-select:focus {
            background-color: #2b2b2b;
            color: #fff;
            border-color: #6c63ff;
            box-shadow: none;
        }
        label, .form-text {
            color: #bbb;
        }
        .btn-primary {
            background-color: #6c63ff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #584ff2;
        }
        a {
            color: #6c63ff;
        }
        a:hover {
            color: #887fff;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width: 400px;">
    <h4 class="text-center mb-4" style="color: #6c63ff;">Criar Sua Conta</h4>

    <?php if ($erro): ?>
        <div class="alert alert-danger py-2"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST" action="cadastro_controller.php">
        <div class="mb-3">
            <label class="form-label">Nome Completo:</label>
            <input type="text" name="nome" class="form-control" value="<?= $campos['nome'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nome de Usuário (@username):</label>
            <input type="text" name="username" class="form-control" value="<?= $campos['username'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" value="<?= $campos['email'] ?>" required>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Senha:</label>
                <input type="password" name="senha" class="form-control" required>
                <div class="form-text">Mín. 6 caracteres, 1 Maiúscula e 1 Número.</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Confirmação:</label>
                <input type="password" name="confirmar" class="form-control" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Data de Nasc.:</label>
                <input type="date" name="data_nascimento" class="form-control" value="<?= $campos['data_nascimento'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Gênero:</label>
                <select name="genero" class="form-select" required>
                    <option value="">Selecione</option>
                    <option value="feminino" <?= $campos['genero'] == 'feminino' ? 'selected' : '' ?>>Feminino</option>
                    <option value="masculino" <?= $campos['genero'] == 'masculino' ? 'selected' : '' ?>>Masculino</option>
                    <option value="outro" <?= $campos['genero'] == 'outro' ? 'selected' : '' ?>>Outro</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-2">Cadastrar</button>
    </form>

    <p class="text-center mt-3 mb-0">
        Já tem conta? <a href="login_controller.php">Faça Login</a>
    </p>
</div>

</body>
</html>
