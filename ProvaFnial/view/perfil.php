<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Rede Social</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .profile-pic-lg { width: 120px; height: 120px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">

<?php include '../view/utils/nav_bar.php'; ?>

<div class="container mt-4" style="max-width: 800px;">
    <h3 class="mb-4">Meu Perfil</h3>

    <?php if ($erro): ?>
        <div class="alert alert-danger py-2"><?= $erro ?></div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="alert alert-success py-2"><?= $sucesso ?></div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <img src="../view/utils/auth.php?id=<?= $perfil['id'] ?>" 
                         alt="Foto de Perfil" 
                         class="rounded-circle profile-pic-lg mb-3 border border-3 border-primary">
                    
                    <h5><?= htmlspecialchars($perfil['nome']) ?></h5>
                    <p class="text-muted mb-3">@<?= htmlspecialchars($perfil['username']) ?></p>

                    <form method="POST" action="perfil_controller.php" enctype="multipart/form-data">
                        <label for="foto-upload" class="btn btn-sm btn-outline-primary w-100 mb-2">
                            <i class="bi bi-camera"></i> Alterar Foto
                        </label>
                        <input type="file" name="foto" id="foto-upload" class="d-none" accept="image/jpeg, image/png, image/gif" onchange="this.form.submit()">
                        <input type="hidden" name="atualizar_foto" value="1">
                    </form>
                    <small class="text-muted">A foto será atualizada automaticamente.</small>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Alterar Informações Pessoais</h5>
                    <form method="POST" action="perfil_controller.php">
                        
                        <div class="mb-3">
                            <label class="form-label">Nome Completo:</label>
                            <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($perfil['nome']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nome de Usuário (@username):</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($perfil['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email:</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($perfil['email']) ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Data de Nasc.:</label>
                                <input type="date" name="data_nascimento" class="form-control" value="<?= htmlspecialchars($perfil['data_nascimento']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gênero:</label>
                                <select name="genero" class="form-select" required>
                                    <option value="feminino" <?= $perfil['genero'] == 'feminino' ? 'selected' : '' ?>>Feminino</option>
                                    <option value="masculino" <?= $perfil['genero'] == 'masculino' ? 'selected' : '' ?>>Masculino</option>
                                    <option value="outro" <?= $perfil['genero'] == 'outro' ? 'selected' : '' ?>>Outro</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" name="atualizar_info" class="btn btn-success w-100 mt-2">Salvar Alterações</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>